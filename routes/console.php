<?php
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

Artisan::command('vibezen:admin {email} {--name=Administrator} {--reset}',function(){
 $email=strtolower(trim($this->argument('email')));
 if(!filter_var($email,FILTER_VALIDATE_EMAIL))return $this->error('Enter a valid email.');
 $account=User::firstOrNew(['email'=>$email]);
 if($account->exists && !$this->option('reset'))return $this->error('Already registered. Use --reset to replace its password.');
 $password=$this->secret('New password (12–72 bytes)');
 if(strlen($password)<12||strlen($password)>72||$password!==$this->secret('Repeat password')){
  $this->error('Passwords must match and have 12–72 bytes.');return 1;
 }
 $account->name=$this->option('name');
 $account->password=Hash::make($password);
 $account->save();
 $this->info('Administrator saved.');
})->purpose('Create an administrator or reset a password from a trusted terminal');
