<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdministrativeStructure extends Model
{
    use HasFactory;
    protected $table = 'administrative_structure';

    protected $guarded = [];

    public function getImage(){
        if($this->image)
            return url('uploads/images/' . $this->image);

            return url('uploads/default/administrativeStructures.webp');
    }
}
