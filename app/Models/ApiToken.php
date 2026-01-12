<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ApiToken extends Model {
    protected $fillable=['user_id','token_hash','expires_at'];
    public $timestamps=false;
}
