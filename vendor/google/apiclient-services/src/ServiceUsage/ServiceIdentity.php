<?php


namespace Google\Service\ServiceUsage;

class ServiceIdentity extends \Google\Model
{
  
  public $email;
  
  public $uniqueId;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setUniqueId($uniqueId)
  {
    $this->uniqueId = $uniqueId;
  }
  
  public function getUniqueId()
  {
    return $this->uniqueId;
  }
}


class_alias(ServiceIdentity::class, 'Google_Service_ServiceUsage_ServiceIdentity');
