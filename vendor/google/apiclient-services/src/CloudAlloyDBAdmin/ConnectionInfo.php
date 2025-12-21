<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ConnectionInfo extends \Google\Model
{
  
  public $instanceUid;
  
  public $ipAddress;
  
  public $name;
  
  public $publicIpAddress;

  
  public function setInstanceUid($instanceUid)
  {
    $this->instanceUid = $instanceUid;
  }
  
  public function getInstanceUid()
  {
    return $this->instanceUid;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPublicIpAddress($publicIpAddress)
  {
    $this->publicIpAddress = $publicIpAddress;
  }
  
  public function getPublicIpAddress()
  {
    return $this->publicIpAddress;
  }
}


class_alias(ConnectionInfo::class, 'Google_Service_CloudAlloyDBAdmin_ConnectionInfo');
