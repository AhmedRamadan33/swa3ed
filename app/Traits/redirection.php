<?php

namespace App\Traits;

use App\Models\File;
use App\Models\Setting;
use DateTime;
use DateTimeZone;

trait redirection
{
    public function Files()
    {
        return $this->morphMany(File::class, 'fileable');
    }
    
    public function getUrl(){
        if($this->type == "url"){
            return $this->url;
        } if($this->type == "file"){
            return url($this->table . '/files/' . $this->id);
        } else if($this->type == "text"){
            return url($this->table . '/' . $this->id);
        }
    }
}