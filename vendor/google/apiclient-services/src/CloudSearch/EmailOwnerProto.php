<?php


namespace Google\Service\CloudSearch;

class EmailOwnerProto extends \Google\Model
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


class_alias(EmailOwnerProto::class, 'Google_Service_CloudSearch_EmailOwnerProto');
