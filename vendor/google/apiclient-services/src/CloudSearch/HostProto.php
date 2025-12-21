<?php


namespace Google\Service\CloudSearch;

class HostProto extends \Google\Model
{
  
  public $hostName;
  
  public $hostOwner;

  
  public function setHostName($hostName)
  {
    $this->hostName = $hostName;
  }
  
  public function getHostName()
  {
    return $this->hostName;
  }
  
  public function setHostOwner($hostOwner)
  {
    $this->hostOwner = $hostOwner;
  }
  
  public function getHostOwner()
  {
    return $this->hostOwner;
  }
}


class_alias(HostProto::class, 'Google_Service_CloudSearch_HostProto');
