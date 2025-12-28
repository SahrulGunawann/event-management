<?php


namespace Google\Service\Keep;

class Group extends \Google\Model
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


class_alias(Group::class, 'Google_Service_Keep_Group');
