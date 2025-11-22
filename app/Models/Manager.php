<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manager extends Model
{
    use HasFactory;
    protected $table = 'managers';

    protected $guarded = [];

    public function getImage(){
        if($this->image)
            return url('uploads/images/' . $this->image);

            return url('uploads/images/default.jpg');
    }
}
