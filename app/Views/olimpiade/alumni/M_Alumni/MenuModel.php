<?php

namespace App\Models\Alumni;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table            = 'menu';
    protected $primaryKey       = 'id_menu';
    protected $allowedFields    = ['title', 'link', 'icon', 'parent_id', 'is_have_child'];
    protected $returnType       = 'object';

    // Get detail group
    public function getGroup($id_group)
    {
        return $this->db->table('level')
                        ->where('id_level', $id_group)
                        ->get()
                        ->getRow();
    }

    // Get menu + akses hak akses dari privileges
    public function getMenusWithAccess($id_group)
    {
        $query = $this->db->query("
            SELECT 
                m.id_menu,
                m.title,
                m.parent_id,
                IF(p.id_level IS NULL, 0, 1) AS has_access
            FROM 
                menu m
            LEFT JOIN 
                privileges p ON m.id_menu = p.id_menu AND p.id_level = ?
            ORDER BY 
                m.parent_id, m.id_menu
        ", [$id_group]);

        return $query->getResult(); // CI4-style
    }

    // Ambil child menu berdasarkan parent_id
    public function getChildMenus($parent_id)
    {
        return $this->db->table('menu')
                        ->select('title, link')
                        ->where('parent_id', $parent_id)
                        ->get()
                        ->getResult();
    }

    // Ambil semua menu berdasarkan grup (dengan struktur anak-anak jika ada)
    public function getMenusByGroup($group_id)
    {
        $menus = $this->db->table('menu')
                          ->select('menu.id_menu, menu.title, menu.link, menu.icon, menu.is_have_child')
                          ->join('privileges', 'menu.id_menu = privileges.id_menu')
                          ->where('privileges.id_level', $group_id)
                          ->get()
                          ->getResult();

        $menu_tree = [];

        foreach ($menus as $menu) {
            if ($menu->is_have_child == 0) {
                // cari anak-anaknya berdasarkan parent_id
                $children = array_filter($menus, function ($submenu) use ($menu) {
                    return $submenu->is_have_child == $menu->id_menu;
                });

                $menu->children = array_values($children);
                $menu_tree[] = $menu;
            }
        }

        return $menu_tree;
    }
}
