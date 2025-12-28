<?php


namespace Google\Service\CloudSearch;

class Recipient extends \Google\Model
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


class_alias(Recipient::class, 'Google_Service_CloudSearch_Recipient');
