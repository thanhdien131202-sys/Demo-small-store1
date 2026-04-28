<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuOption extends Model
{
    //
}
public function values()
{
    return $this->hasMany(MenuOptionValue::class, 'option_id');
}
