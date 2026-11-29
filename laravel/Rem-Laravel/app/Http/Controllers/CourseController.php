<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    // function __construct()
    // {
    //     throw new \Exception('Not implemented');
    // }

    static function index(): string {
        return "hello from index controller";
    }
}
