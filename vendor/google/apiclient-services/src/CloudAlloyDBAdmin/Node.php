<?php


namespace Google\Service\CloudAlloyDBAdmin;

class Node extends \Google\Model
{
  
  public $id;
  
  public $ip;
  
  public $state;
  
  public $zoneId;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIp($ip)
  {
    $this->ip = $ip;
  }
  
  public function getIp()
  {
    return $this->ip;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setZoneId($zoneId)
  {
    $this->zoneId = $zoneId;
  }
  
  public function getZoneId()
  {
    return $this->zoneId;
  }
}


class_alias(Node::class, 'Google_Service_CloudAlloyDBAdmin_Node');
