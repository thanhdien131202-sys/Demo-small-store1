<?php

namespace App\Models;
app/Models/Menu.php
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
   protected $table = 'menus';

    protected $fillable = [
        'name',
        'price',
        'category_id'
    ];
}
public function variants()
{
    return $this->hasMany(MenuVariant::class);
}

public function options()
{
    return $this->hasMany(MenuOption::class);
}