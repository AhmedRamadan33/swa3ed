<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurService extends Model
{
    use HasFactory;
    protected $table = 'our_services';

    protected $guarded = [];
    public function getImage(){
        if($this->image)
            return url('uploads/images/' . $this->image);

            return url('uploads/images/default.jpg');
    }
}
