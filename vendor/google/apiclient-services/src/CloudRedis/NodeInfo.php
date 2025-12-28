<?php


namespace Google\Service\CloudRedis;

class NodeInfo extends \Google\Model
{
  
  public $id;
  
  public $zone;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(NodeInfo::class, 'Google_Service_CloudRedis_NodeInfo');
