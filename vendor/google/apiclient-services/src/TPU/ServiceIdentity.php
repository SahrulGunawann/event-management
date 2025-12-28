<?php


namespace Google\Service\TPU;

class ServiceIdentity extends \Google\Model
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


class_alias(ServiceIdentity::class, 'Google_Service_TPU_ServiceIdentity');
