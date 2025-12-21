<?php


namespace Google\Service\Meet;

class SignedinUser extends \Google\Model
{
  
  public $displayName;
  
  public $user;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(SignedinUser::class, 'Google_Service_Meet_SignedinUser');
