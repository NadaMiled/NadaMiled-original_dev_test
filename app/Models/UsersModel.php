<?php

/*namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{
   // protected $table = 'users';

   private $users;
   
   function __construct() 
   {
       parent::__construct();

       $this->users = [
        'admin' => [
                'name' => 'Administrateur 1', 
                'password' => password_hash('password1',  PASSWORD_DEFAULT), 
                'role' => 'admin',
                'status' => 'enabled'
            ]
        ];
   }

    public function authenticateUser($username, $password)
    {
        if ( ! $username || ! $password)
            return FALSE;

        if ( ! isset ($this->users[$username]))
            return FALSE;

        if ($this->users[$username]['role'] !== 'admin' || 
            $this->users[$username]['status'] !== 'enabled' ||
            $this->users[$username]['password'] != password_hash($password,  PASSWORD_DEFAULT))
            return FALSE;
        
        /* clean the user before we return it 

        $current_user = [
            'name' => $this->users[$username]['name'],
            'role' => $this->users[$username]['role']
        ];

        return $current_user;
    }
} */

namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    // Autorise insert/update si besoin plus tard
    protected $allowedFields = ['username', 'password', 'name', 'role', 'status'];

    public function authenticateUser($username, $password)
    {
        if (!$username || !$password) {
            return false;
        }

        // Chercher l'utilisateur en DB
        $user = $this->where('username', $username)->first();

        if (!$user) {
            return false;
        }

        // Vérifier role + status
        if (($user['role'] ?? null) !== 'admin' || ($user['status'] ?? null) !== 'enabled') {
            return false;
        }

        // Vérifier mot de passe (hash recommandé)
        $stored = $user['password'] ?? '';

        // Si la DB contient un hash -> password_verify
        // clair d'abord, sinon hash
        if ($password !== $stored && !password_verify($password, $stored)) {
            return false;
        }

        // Ce qu'on garde en session
        return [
            'id'   => $user['id'],
            'name' => $user['name'],
            'role' => $user['role'],
        ];
    }
}