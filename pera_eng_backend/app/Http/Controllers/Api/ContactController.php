<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactController extends Controller
{
    /**
     * GET /api/contact-messages
     * Query params:
     *  - q: search across name, email, message
     *  - status: New|Replied|In Progress|Completed (case-insensitive). "all" or empty = no filter
     *  - sort: id|name|email|status|created_at (default created_at; 'status' only if column exists)
     *  - order: asc|desc (default desc)
     *  - per_page: integer; if provided (>0) returns paginator; otherwise returns all (capped by 1000)
     */
    public function index(Request $request): JsonResponse
    {
        $q       = trim((string) $request->query('q', ''));
        $status  = $request->query('status');
        $sort    = $request->query('sort', 'created_at');
        $order   = strtolower($request->query('order', 'desc')) === 'asc' ? 'asc' : 'desc';
        $perPage = (int) $request->query('per_page', 0);

        $hasStatus = Schema::hasColumn('contact_messages', 'status');

        $allowedSort = ['id', 'name', 'email', 'created_at'];
        if ($hasStatus) {
            $allowedSort[] = 'status';
        }
        if (! in_array($sort, $allowedSort, true)) {
            $sort = 'created_at';
        }

        $query = ContactMessage::query();

        // Search
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('message', 'like', "%{$q}%");
            });
        }

        // Status filter (only if column exists)
        if ($hasStatus && $status && strtolower($status) !== 'all') {
            $normalized = $this->normalizeStatus($status);
            if ($normalized) {
                $query->where('status', $normalized);
            }
        }

        $query->orderBy($sort, $order);

        // Columns to return (avoid selecting non-existing columns)
        $columns = ['id', 'name', 'email', 'phone', 'message', 'created_at'];
        if ($hasStatus) {
            $columns[] = 'status';
        }

        if ($perPage > 0) {
            $page = $query->select($columns)->paginate($perPage)->appends($request->query());
            return response()->json($page);
        }

        $items = $query->select($columns)->limit(1000)->get();

        return response()->json(['data' => $items]);
    }

    /**
     * POST /api/contact
     * Validated by StoreContactMessageRequest
     */
    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        $data = $request->validated();

        $hasStatus = Schema::hasColumn('contact_messages', 'status');

        // Default/normalize status ONLY if the column exists
        if ($hasStatus) {
            if (empty($data['status'])) {
                $data['status'] = 'New';
            } else {
                $data['status'] = $this->normalizeStatus($data['status']) ?? 'New';
            }
        } else {
            unset($data['status']); // avoid unknown column errors on mass-assign
        }

        $msg = ContactMessage::create($data);

        // (Optional) email notification
        // Mail::to('peraengineering.pvt@gmail.com')->send(new ContactMessageReceived($msg));

        return response()->json([
            'ok'      => true,
            'message' => 'Thanks! Your message has been received.',
            'id'      => $msg->id,
        ], 201);
    }

    /**
     * GET /api/contact-messages/{contactMessage}
     */
    public function show(ContactMessage $contactMessage): JsonResponse
    {
        return response()->json($contactMessage);
    }

    /**
     * PATCH /api/contact-messages/{contactMessage}
     * Body: { status: "New|Replied|In Progress|Completed" }
     */
    public function update(Request $request, ContactMessage $contactMessage): JsonResponse
    {
        $hasStatus = Schema::hasColumn('contact_messages', 'status');
        if (! $hasStatus) {
            return response()->json([
                'message' => 'Status updates are not available: `status` column is missing.'
            ], 422);
        }

        $validated = $request->validate([
            'status' => 'required|string|in:New,Replied,In Progress,Completed',
        ]);

        $prev = $contactMessage->status;
        $contactMessage->status = $this->normalizeStatus($validated['status']) ?? $contactMessage->status;

        // Example: auto-stamp replied_at when transitioning to Replied (only if column exists & fillable)
        if (
            $prev !== 'Replied' &&
            $contactMessage->status === 'Replied' &&
            Schema::hasColumn('contact_messages', 'replied_at') &&
            $contactMessage->isFillable('replied_at')
        ) {
            $contactMessage->replied_at = Carbon::now();
        }

        $contactMessage->save();

        return response()->json([
            'message' => 'Updated',
            'data'    => $contactMessage,
        ]);
    }

    /**
     * DELETE /api/contact-messages/{contactMessage}
     */
    public function destroy(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->delete();
        return response()->json(['message' => 'Deleted'], 200);
    }

    /**
     * GET /api/contact-messages/export?format=csv&q=&status=
     * Streams a CSV of messages (optionally filter by q/status like index).
     */
    public function export(Request $request): StreamedResponse
    {
        $q         = trim((string) $request->query('q', ''));
        $status    = $request->query('status');
        $hasStatus = Schema::hasColumn('contact_messages', 'status');

        $query = ContactMessage::query()->orderByDesc('created_at');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('message', 'like', "%{$q}%");
            });
        }

        if ($hasStatus && $status && strtolower($status) !== 'all') {
            $normalized = $this->normalizeStatus($status);
            if ($normalized) {
                $query->where('status', $normalized);
            }
        }

        $columns = ['id', 'name', 'email', 'phone', 'message', 'created_at'];
        if ($hasStatus) {
            $columns[] = 'status';
        }

        $items = $query->get($columns);

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contact_messages.csv"',
        ];

        $callback = static function () use ($items, $hasStatus) {
            $out = fopen('php://output', 'w');
            // Header row
            $header = ['ID', 'Name', 'Email', 'Phone', 'Date'];
            if ($hasStatus) $header[] = 'Status';
            $header[] = 'Message';
            fputcsv($out, $header);

            foreach ($items as $c) {
                $row = [
                    $c->id,
                    $c->name,
                    $c->email,
                    $c->phone,
                    optional($c->created_at)->toDateString(),
                ];
                if ($hasStatus) $row[] = $c->status;
                $row[] = $c->message;
                fputcsv($out, $row);
            }
            fclose($out);
        };

        return response()->streamDownload($callback, 'contact_messages.csv', $headers);
    }

    /**
     * Normalize user-facing status variants to canonical values.
     */
    private function normalizeStatus(?string $status): ?string
    {
        if (! $status) return null;
        $s = strtolower(trim($status));
        return match ($s) {
            'new'                                  => 'New',
            'replied'                              => 'Replied',
            'in progress', 'in_progress', 'in-progress' => 'In Progress',
            'completed', 'complete', 'done'        => 'Completed',
            default                                => null,
        };
    }
}
