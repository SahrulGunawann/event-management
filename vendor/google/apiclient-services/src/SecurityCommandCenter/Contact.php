<?php


namespace Google\Service\SecurityCommandCenter;

class Contact extends \Google\Model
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


class_alias(Contact::class, 'Google_Service_SecurityCommandCenter_Contact');
