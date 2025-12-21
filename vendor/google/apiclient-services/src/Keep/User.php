<?php


namespace Google\Service\Keep;

class User extends \Google\Model
{
  
  public $email;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
}


class_alias(User::class, 'Google_Service_Keep_User');
