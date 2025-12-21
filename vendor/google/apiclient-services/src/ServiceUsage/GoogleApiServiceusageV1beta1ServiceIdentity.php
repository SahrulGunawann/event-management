<?php


namespace Google\Service\ServiceUsage;

class GoogleApiServiceusageV1beta1ServiceIdentity extends \Google\Model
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


class_alias(GoogleApiServiceusageV1beta1ServiceIdentity::class, 'Google_Service_ServiceUsage_GoogleApiServiceusageV1beta1ServiceIdentity');
