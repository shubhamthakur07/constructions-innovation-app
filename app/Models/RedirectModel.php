<?php

namespace App\Models;

use CodeIgniter\Model;

class RedirectModel extends Model
{
    protected $table            = 'redirects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'source_url',
        'target_url',
        'redirect_type',
        'is_active',
    ];

    protected $validationRules = [
        'source_url'    => 'required|max_length[500]',
        'target_url'    => 'required|max_length[500]',
        'redirect_type' => 'required|in_list[301,302]',
        'is_active'     => 'in_list[0,1]',
    ];

    /**
     * Returns all active redirects, keyed by their normalised source_url.
     * Used by the filter to do O(1) lookups.
     */
    public function getActiveRedirects(): array
    {
        return $this->where('is_active', 1)->findAll();
    }

    /**
     * Find a redirect that matches the given path.
     * $path must be the normalised, leading-slash-stripped URI path.
     */
    public function findBySourcePath(string $path): ?array
    {
        // Strip leading slash for consistent comparison
        $normalised = ltrim($path, '/');

        $results = $this->where('is_active', 1)->findAll();

        foreach ($results as $row) {
            $source = ltrim($row['source_url'], '/');
            if ($source === $normalised) {
                return $row;
            }
        }

        return null;
    }
}
