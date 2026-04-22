<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'menu_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['parent_id', 'title', 'url', 'type', 'target', 'position', 'is_active'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'title' => 'required|min_length[2]|max_length[255]',
        'url' => 'required|max_length[255]',
        'type' => 'required|in_list[link,button]',
        'target' => 'required|in_list[_self,_blank]',
        'position' => 'integer',
        'is_active' => 'in_list[0,1]',
    ];

    /**
     * Build a nested menu tree from flat items.
     * Returns top-level items with a 'children' key.
     */
    public function getMenuTree(): array
    {
        $items = $this->where('is_active', 1)->orderBy('position', 'ASC')->findAll();
        return $this->buildTree($items);
    }

    /**
     * Build tree from flat array using parent_id.
     */
    private function buildTree(array $items, ?int $parentId = null): array
    {
        $branch = [];
        foreach ($items as $item) {
            $itemParent = $item['parent_id'] ? (int) $item['parent_id'] : null;
            if ($itemParent === $parentId) {
                $children = $this->buildTree($items, (int) $item['id']);
                $item['children'] = $children;
                $branch[] = $item;
            }
        }
        return $branch;
    }
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;
}
