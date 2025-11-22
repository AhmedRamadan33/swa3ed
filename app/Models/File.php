<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;
    protected $table = 'files';

    protected $guarded = [];

    public function fileable()
    {
        return $this->morphTo();
    }

    public function getName(){
        if($this->fileable)
            return $this->fileable->name;
        

        return "";
    }

    public function getFile(){
        if($this->src)
            return url('uploads/files/' . $this->src);

            return url('uploads/files/default.pdf');
    }
}
