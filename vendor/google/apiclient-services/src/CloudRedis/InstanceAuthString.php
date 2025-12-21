<?php


namespace Google\Service\CloudRedis;

class InstanceAuthString extends \Google\Model
{
  
  public $authString;

  
  public function setAuthString($authString)
  {
    $this->authString = $authString;
  }
  
  public function getAuthString()
  {
    return $this->authString;
  }
}


class_alias(InstanceAuthString::class, 'Google_Service_CloudRedis_InstanceAuthString');
