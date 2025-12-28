<?php


namespace Google\Service\BeyondCorp;

class ServiceAccount extends \Google\Model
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


class_alias(ServiceAccount::class, 'Google_Service_BeyondCorp_ServiceAccount');
