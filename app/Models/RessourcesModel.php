<?php

namespace App\Models;

use CodeIgniter\Model;

class RessourcesModel extends Model
/*{
    protected $table = 'ressources';

    public function getRessources($slug = false, $visible_only = true)
    {
        if ($slug === false)
        {
            if ($visible_only)
                return $this->where(['status' => 'visible'])->findAll();
            else
                return $this->findAll();     
        }

        $search_array = ['slug' => $slug];

        if ($visible_only)
            $search_array['status'] = 'visible';

        return $this->asArray()
                ->where($search_array)
                ->first();
    }
}*/

{
    protected $table = 'ressources';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'type',
        'slug',
        'name',
        'description',
        'long_description',
        'image_src',
        'website',
        'is_free',
        'rating',
        'creation_date',
        'status'
    ];

    public function getRessources($slug = false, $visible_only = true)
    {
        if ($slug === false) {
            if ($visible_only) {
                return $this->where('status', 'visible')->findAll();
            }
            return $this->findAll();
        }

        return $this->where('slug', $slug)
                    ->where('status', 'visible')
                    ->first();
    }

    
    public function searchRessources(array $filters)
    {
        $builder = $this->builder();

        // public: seulement visibles
        $builder->where('status', 'visible');

        // q (texte)
        $q = trim($filters['q'] ?? '');
        if ($q !== '') {
            $builder->groupStart()
                    ->like('name', $q)
                    ->orLike('description', $q)
                    ->orLike('long_description', $q)
                    ->groupEnd();
        }

        // type
        $type = trim($filters['type'] ?? '');
        if ($type !== '') {
            $builder->where('type', $type);
        }

        // is_free
        $is_free = trim($filters['is_free'] ?? '');
        if (in_array($is_free, ['yes', 'no'], true)) {
            $builder->where('is_free', $is_free);
        }

        // min_rating
        $min_rating = $filters['min_rating'] ?? '';
        if ($min_rating !== '' && is_numeric($min_rating)) {
            $builder->where('rating >=', (int)$min_rating);
        }

        // tri
        $builder->orderBy('rating', 'DESC');

        return $builder->get()->getResultArray();
    }
}