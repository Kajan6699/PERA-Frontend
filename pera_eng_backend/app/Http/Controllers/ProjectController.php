<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    /** ---------------------------
     * Helpers
     * --------------------------- */
    protected function normalizeStatus(?string $status): ?string
    {
        if ($status === null) return null;
        if ($status === 'all') return null;
        if ($status === 'completed') return 'finished';
        return $status;
    }

    protected function validateStatus(Request $request): string
    {
        $status = $request->validate([
            'status' => ['required', 'string', Rule::in(['ongoing', 'finished', 'completed'])],
        ])['status'];

        return $this->normalizeStatus($status) ?? 'ongoing';
    }

    /** ---------------------------
     * GET /api/projects
     * Examples:
     *  - /api/projects?grouped=1
     *  - /api/projects?status=finished&per_page=9&sort=updated_at&order=desc
     *  - /api/projects?status=completed&limit=3&sort=updated_at&order=desc
     *  - /api/projects?status=all&search=matara
     * --------------------------- */
    public function index(Request $request)
    {
        // Status normalization (supports "completed" and "all")
        $status = $this->normalizeStatus($request->query('status'));

        // Whitelist sort columns
        $allowedSort = ['updated_at', 'created_at', 'title', 'owner', 'price', 'id', 'status'];
        $sort = $request->query('sort');
        $sort = in_array($sort, $allowedSort, true) ? $sort : 'updated_at';

        // Accept both "order" and "dir"
        $orderParam = strtolower((string) ($request->query('dir', $request->query('order', 'desc'))));
        $order = $orderParam === 'asc' ? 'asc' : 'desc';

        // Grouped response (ongoing + finished)
        if ($request->boolean('grouped')) {
            $base = Project::query();
            $ongoing  = (clone $base)->where('status', 'ongoing')->orderBy($sort, $order)->get();
            $finished = (clone $base)->where('status', 'finished')->orderBy($sort, $order)->get();

            return response()->json([
                'ongoing'  => ProjectResource::collection($ongoing)->resolve(),
                'finished' => ProjectResource::collection($finished)->resolve(),
            ]);
        }

        // Search: accept "q" or "search"
        $q = trim((string) ($request->query('q', $request->query('search', ''))));

        $query = Project::query();

        if ($status) {
            $query->where('status', $status);
        }

        if ($q !== '') {
            $query->where(function ($x) use ($q) {
                $x->where('title', 'like', "%{$q}%")
                  ->orWhere('owner', 'like', "%{$q}%")
                  ->orWhere('address', 'like', "%{$q}%")
                  ->orWhere('blurb', 'like', "%{$q}%");
            });
        }

        $query->orderBy($sort, $order);

        // Pagination: accept per_page or size
        $perPage = (int) ($request->query('per_page', $request->query('size', 0)));
        if ($perPage > 0) {
            $paginator = $query->paginate($perPage)->appends($request->query());
            return ProjectResource::collection($paginator);
        }

        // Or simple limit for array responses
        $limit = (int) ($request->query('limit', $request->query('_limit', 0)));
        if ($limit > 0) {
            $items = $query->limit($limit)->get();
            return ProjectResource::collection($items);
        }

        // Fallback: all
        return ProjectResource::collection($query->get());
    }

    /** GET /api/projects/{project} */
    public function show(Project $project)
    {
        return new ProjectResource($project);
    }

    /**
     * POST /api/projects
     * Uploads:
     *  - img (file)           ← preferred (cover)
     *  - cover (file)         ← backward-compat alias
     *  - images[] (files)     ← gallery
     *  - replace_gallery is ignored on create
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'blurb'        => 'nullable|string',
            'description'  => 'nullable|string', // mapped to blurb
            'owner'        => 'nullable|string|max:255',
            'address'      => 'nullable|string|max:255',
            'price'        => 'nullable|string|max:255',
            'status'       => ['required', 'string', Rule::in(['ongoing','finished','completed'])],
            'img'          => 'nullable|image|max:5120', // 5MB
            'cover'        => 'nullable|image|max:5120',
            'images.*'     => 'nullable|image|max:8192', // 8MB each
        ]);

        $payload = [
            'title'   => $data['title'],
            'blurb'   => $data['blurb'] ?? ($data['description'] ?? null),
            'owner'   => $data['owner'] ?? null,
            'address' => $data['address'] ?? null,
            'price'   => $data['price'] ?? null,
            'status'  => $this->normalizeStatus($data['status']) ?? 'ongoing',
            'img'     => null,
            'images'  => [],
        ];

        // Cover upload
        if ($request->hasFile('img')) {
            $payload['img'] = $request->file('img')->store('uploads/projects', 'public');
        } elseif ($request->hasFile('cover')) {
            $payload['img'] = $request->file('cover')->store('uploads/projects', 'public');
        }

        // Gallery uploads
        $gallery = [];
        if ($request->hasFile('images')) {
            foreach ((array) $request->file('images') as $file) {
                if ($file) {
                    $gallery[] = $file->store('uploads/projects', 'public');
                }
            }
        }
        $payload['images'] = $gallery;

        $project = Project::create($payload);
        return (new ProjectResource($project))->response()->setStatusCode(201);
    }

    /**
     * PUT/PATCH /api/projects/{project}
     * Uploads:
     *  - img (file) | cover (file) → cover image
     *  - images[] (files)          → gallery (append or replace with replace_gallery=1 OR replace=1)
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title'           => 'sometimes|required|string|max:255',
            'blurb'           => 'nullable|string',
            'description'     => 'nullable|string',
            'owner'           => 'nullable|string|max:255',
            'address'         => 'nullable|string|max:255',
            'price'           => 'nullable|string|max:255',
            'status'          => ['sometimes','required','string', Rule::in(['ongoing','finished','completed'])],
            'img'             => 'nullable|image|max:5120',
            'cover'           => 'nullable|image|max:5120',
            'images.*'        => 'nullable|image|max:8192',
            'replace_gallery' => 'nullable|boolean',
            'replace'         => 'nullable|boolean', // alias
        ]);

        // Basic fields
        $project->fill([
            'title'   => $data['title'] ?? $project->title,
            'blurb'   => $data['blurb'] ?? ($data['description'] ?? $project->blurb),
            'owner'   => $data['owner'] ?? $project->owner,
            'address' => $data['address'] ?? $project->address,
            'price'   => $data['price'] ?? $project->price,
            'status'  => array_key_exists('status', $data)
                ? ($this->normalizeStatus($data['status']) ?? $project->status)
                : $project->status,
        ]);

        // Cover (prefer 'img', fallback 'cover')
        if ($request->hasFile('img')) {
            $project->img = $request->file('img')->store('uploads/projects', 'public');
        } elseif ($request->hasFile('cover')) {
            $project->img = $request->file('cover')->store('uploads/projects', 'public');
        }

        // Gallery
        $existing = Arr::wrap(is_array($project->images) ? $project->images : json_decode((string) $project->images, true));
        $replace = $request->boolean('replace_gallery') || $request->boolean('replace'); // alias support
        $gallery  = $replace ? [] : $existing;

        if ($request->hasFile('images')) {
            foreach ((array) $request->file('images') as $file) {
                if ($file) {
                    $gallery[] = $file->store('uploads/projects', 'public');
                }
            }
        }

        if ($replace || $request->hasFile('images')) {
            $project->images = array_values(array_unique(array_filter($gallery)));
        }

        $project->save();

        return new ProjectResource($project->refresh());
    }

    /** DELETE /api/projects/{project} */
    public function destroy(Project $project)
    {
        $project->delete();
        return response()->noContent();
    }

    /**
     * POST /api/projects/{project}/status    (back-compat)
     * Body: { "status": "ongoing" | "finished" | "completed" }
     */
    public function status(Request $request, Project $project)
    {
        $project->status = $this->validateStatus($request);
        $project->save();

        return new ProjectResource($project);
    }

    /**
     * PATCH /api/projects/{project}/status   (preferred by new frontend)
     * Body: { "status": "ongoing" | "completed" }
     */
    public function updateStatus(Request $request, Project $project)
    {
        $project->status = $this->validateStatus($request);
        $project->save();

        return response()->json([
            'ok'     => true,
            'id'     => $project->id,
            'status' => $project->status,
        ]);
    }

    /**
     * GET /api/projects/count?status=finished
     * Also accepts status=completed (mapped to finished) or status=all.
     * Returns: { "count": 42 }
     */
    public function count(Request $request)
    {
        $status = $this->normalizeStatus($request->query('status'));

        $q = Project::query();
        if ($status) $q->where('status', $status);

        return response()->json(['count' => $q->count()]);
    }

    /**
     * GET /api/projects/stats
     * Alias: GET /api/projects/counts
     * Returns: { "ongoing": N, "completed": M }
     */
    public function stats()
    {
        return response()->json([
            'ongoing'   => Project::where('status', 'ongoing')->count(),
            'completed' => Project::where('status', 'finished')->count(),
        ]);
    }

    /** Back-compat alias if you register it to this action. */
    public function counts()
    {
        return $this->stats();
    }
}
