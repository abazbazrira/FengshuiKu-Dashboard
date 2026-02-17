<?php

namespace App\Services;

use App\Models\Knowledge;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class VectorSyncService
{
    /**
     * Vector tables to sync to (supports multiple embedding providers).
     */
    protected array $vectorTables = [
        'knowledge_vectors_gemini',  // 768 dimensions (Gemini text-embedding-004)
        'knowledge_vectors_openai',  // 1536 dimensions (OpenAI text-embedding-3-small)
    ];

    /**
     * Sync a single knowledge document to the vector database.
     */
    public function sync(Knowledge $knowledge): array
    {
        try {
            $knowledge->update(['sync_status' => 'processing']);

            // Prepare the knowledge data for vector storage
            $data = $this->prepareKnowledgeData($knowledge);

            // Upsert to vector database
            $this->upsertToVectorDb($knowledge->id, $data);

            // Update sync status
            $knowledge->update([
                'sync_status' => 'synced',
                'synced_at' => now(),
                'sync_error' => null,
            ]);

            return [
                'success' => true,
                'message' => "Knowledge '{$knowledge->title}' synced successfully.",
            ];
        } catch (\Exception $e) {
            Log::error("Vector sync failed for knowledge {$knowledge->id}: " . $e->getMessage());

            $knowledge->update([
                'sync_status' => 'failed',
                'sync_error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => "Sync failed: " . $e->getMessage(),
            ];
        }
    }

    /**
     * Sync all pending knowledge documents.
     */
    public function syncAll(): array
    {
        $pendingKnowledges = Knowledge::whereIn('sync_status', ['pending', 'failed'])
            ->where('is_active', true)
            ->get();

        $results = [
            'total' => $pendingKnowledges->count(),
            'success' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        foreach ($pendingKnowledges as $knowledge) {
            $result = $this->sync($knowledge);
            if ($result['success']) {
                $results['success']++;
            } else {
                $results['failed']++;
                $results['errors'][] = [
                    'id' => $knowledge->id,
                    'title' => $knowledge->title,
                    'error' => $result['message'],
                ];
            }
        }

        return $results;
    }

    /**
     * Prepare knowledge data for vector storage.
     */
    protected function prepareKnowledgeData(Knowledge $knowledge): array
    {
        $content = $knowledge->description ?? '';

        // If there's a file, get the file URL for the API to process
        $fileUrl = null;
        if ($knowledge->file_path) {
            $fileUrl = Storage::disk('public')->url($knowledge->file_path);
        }

        return [
            'title' => $knowledge->title,
            'type' => $knowledge->type,
            'content' => $content,
            'file_url' => $fileUrl,
            'file_path' => $knowledge->file_path,
            'is_active' => $knowledge->is_active,
            'created_at' => $knowledge->created_at->toISOString(),
            'updated_at' => $knowledge->updated_at->toISOString(),
        ];
    }

    /**
     * Upsert knowledge data to the vector database.
     * This stores the raw data - the Edge Function will handle vectorization.
     * Syncs to ALL configured vector tables (Gemini and OpenAI).
     */
    protected function upsertToVectorDb(int $knowledgeId, array $data): void
    {
        $connection = DB::connection('supabase');

        $record = [
            'knowledge_id' => $knowledgeId,
            'title' => $data['title'],
            'type' => $data['type'],
            'content' => $data['content'],
            'file_url' => $data['file_url'],
            'file_path' => $data['file_path'],
            'is_active' => $data['is_active'],
            'metadata' => json_encode([
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]),
            'updated_at' => now(),
        ];

        // Upsert to ALL vector tables
        foreach ($this->vectorTables as $tableName) {
            $exists = $connection->table($tableName)
                ->where('knowledge_id', $knowledgeId)
                ->exists();

            if ($exists) {
                $connection->table($tableName)
                    ->where('knowledge_id', $knowledgeId)
                    ->update($record);
            } else {
                $recordWithCreatedAt = $record;
                $recordWithCreatedAt['created_at'] = now();
                $connection->table($tableName)->insert($recordWithCreatedAt);
            }
        }
    }

    /**
     * Delete knowledge from vector database.
     * Deletes from ALL configured vector tables.
     */
    public function delete(int $knowledgeId): bool
    {
        try {
            $connection = DB::connection('supabase');

            // Delete from ALL vector tables
            foreach ($this->vectorTables as $tableName) {
                $connection->table($tableName)
                    ->where('knowledge_id', $knowledgeId)
                    ->delete();
            }

            return true;
        } catch (\Exception $e) {
            Log::error("Failed to delete knowledge {$knowledgeId} from vector db: " . $e->getMessage());
            return false;
        }
    }
}
