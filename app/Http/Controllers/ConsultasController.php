<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Role;

class ConsultasController extends Controller
{
    // TODOS LOS USUARIOS
    public function User(){
        $users = User::all();

        return $users;
    }

    // TODAS LAS CATEGORIAS
    public function Category(){
        $categories = Category::all();

        return $categories;
    }

    // TODOS LOS POSTS
    public function Post(){
        $posts = Post::all();

        return $posts;
    }

    // TODOS LOS PERFILES
    public function Profile(){
        $profiles = Profile::all();

        return $profiles;
    }

    // TODOS LOS ROLES
    public function Role(){
        $roles = Role::all();

        return $roles;
    }
}