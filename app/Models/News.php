<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    protected $table = 'news';

    protected $guarded = [];
    public function getImage(){
        if($this->image)
            return url('uploads/images/' . $this->image);

            return url('uploads/default/new.jpg');
    }
}
