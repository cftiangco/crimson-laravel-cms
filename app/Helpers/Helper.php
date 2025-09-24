<?php

namespace App\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;

class Helper {

   public function __construct() {}


   public static function isAdmin() {
        if(Request::session()->get('user')['user_role_id'] == 1) {
            return true;
        }
        return false;
   }
}