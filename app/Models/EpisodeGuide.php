<?php

namespace App\Models;

use App\Traits\redirection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EpisodeGuide extends Model
{
    use HasFactory, redirection;

    protected $table = 'episode_guides';

    protected $guarded = [];

    public function getFile(){
        if($this->file)
            return url('uploads/files/' . $this->file);

            return url('uploads/files/default.pdf');
    }

    public function Parent()
    {
        return $this->belongsTo(EpisodeGuide::class, 'parent_id');
    } 

    public function Childs()
    {
        return $this->hasMany(EpisodeGuide::class, 'parent_id');
    } 
}
