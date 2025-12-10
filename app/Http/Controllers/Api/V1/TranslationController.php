<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Http\Resources\TranslationResource;
use App\Models\TranslationKey;
use App\Repositories\TranslationRepository;
use App\Services\TranslationService;
use App\Services\TranslationExportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @OA\Tag(
 *     name="Translations",
 *     description="Translation keys and values"
 * )
 */
class TranslationController extends Controller
{
    protected TranslationRepository $repository;

    protected TranslationService $service;

    protected TranslationExportService $exportService;

    public function __construct(
        TranslationRepository $repository,
        TranslationService $service,
        TranslationExportService $exportService
    ) {
        $this->repository = $repository;
        $this->service = $service;
        $this->exportService = $exportService;
    }

    /**
     * @OA\Get(
     *     path="/api/v1/translations",
     *     tags={"Translations"},
     *     summary="List translations",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="locale", in="query", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="tag", in="query", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="key", in="query", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="q", in="query", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="per_page", in="query", required=false, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Paginated list"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $filters = [
            'locale' => $request->query('locale'),
            'tag' => $request->query('tag'),
            'key' => $request->query('key'),
            'q' => $request->query('q'),
        ];

        $perPage = (int) $request->query('per_page', 15);

        $paginator = $this->repository->paginateWithFilters($filters, $perPage);

        return TranslationResource::collection($paginator);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/translations/{id}",
     *     tags={"Translations"},
     *     summary="Show translation",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Translation"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(int $id)
    {
        $translationKey = $this->repository->findWithRelations($id);

        if (! $translationKey) {
            return response()->json(['message' => 'Not found'], Response::HTTP_NOT_FOUND);
        }

        return new TranslationResource($translationKey);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/translations",
     *     tags={"Translations"},
     *     summary="Create translation",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="namespace", type="string", nullable=true),
     *             @OA\Property(property="group", type="string", nullable=true),
     *             @OA\Property(property="key", type="string"),
     *             @OA\Property(property="description", type="string", nullable=true),
     *             @OA\Property(
     *                 property="values",
     *                 type="object"
     *             ),
     *             @OA\Property(
     *                 property="tags",
     *                 type="array",
     *                 @OA\Items(type="string")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Created"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(StoreTranslationRequest $request)
    {
        $data = $request->validated();

        $translationKey = $this->service->create($data);

        return (new TranslationResource($translationKey))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/translations/{id}",
     *     tags={"Translations"},
     *     summary="Update translation",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="namespace", type="string", nullable=true),
     *             @OA\Property(property="group", type="string", nullable=true),
     *             @OA\Property(property="key", type="string"),
     *             @OA\Property(property="description", type="string", nullable=true),
     *             @OA\Property(
     *                 property="values",
     *                 type="object"
     *             ),
     *             @OA\Property(
     *                 property="tags",
     *                 type="array",
     *                 @OA\Items(type="string")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=200, description="Updated"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function update(UpdateTranslationRequest $request, int $id)
    {
        $translationKey = TranslationKey::query()->findOrFail($id);

        $data = $request->validated();

        $translationKey = $this->service->update($translationKey, $data);

        return new TranslationResource($translationKey);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/translations/{id}",
     *     tags={"Translations"},
     *     summary="Delete translation",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy(int $id)
    {
        $translationKey = TranslationKey::query()->findOrFail($id);

        $this->service->delete($translationKey);

        return response()->noContent();
    }

    /**
     * @OA\Get(
     *     path="/api/v1/translations/export/all",
     *     tags={"Translations"},
     *     summary="Export translations JSON",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="locale", in="query", required=false, @OA\Schema(type="string")),
     *     @OA\Parameter(name="tags", in="query", required=false, description="Comma-separated tag slugs", @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Exported JSON")
     * )
     */
    public function export(Request $request)
    {
        $locale = $request->query('locale');
        $tags = $request->query('tags');

        if (is_string($tags)) {
            $tags = array_filter(explode(',', $tags));
        }

        $data = $this->exportService->export($locale, $tags ?: null);

        return response()->json($data);
    }
}
