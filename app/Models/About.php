<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;
    protected $table = 'about';

    public $guarded = [];

    public function getImage(){
        if($this->image)
            return url('uploads/images/' . $this->image);

            return url('uploads/images/default.jpg');
    }
}
