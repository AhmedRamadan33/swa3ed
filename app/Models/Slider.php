<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;
    protected $table = 'sliders';

    public $guarded = [];

    public function getImage(){
        if($this->image)
            return url('uploads/images/' . $this->image);

            return url('uploads/default/slider.jpg');
    }
}
