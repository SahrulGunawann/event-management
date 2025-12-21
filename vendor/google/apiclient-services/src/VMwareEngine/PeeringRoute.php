<?php


namespace Google\Service\VMwareEngine;

class PeeringRoute extends \Google\Model
{
  
  public const DIRECTION_DIRECTION_UNSPECIFIED = 'DIRECTION_UNSPECIFIED';
  
  public const DIRECTION_INCOMING = 'INCOMING';
  
  public const DIRECTION_OUTGOING = 'OUTGOING';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_DYNAMIC_PEERING_ROUTE = 'DYNAMIC_PEERING_ROUTE';
  
  public const TYPE_STATIC_PEERING_ROUTE = 'STATIC_PEERING_ROUTE';
  
  public const TYPE_SUBNET_PEERING_ROUTE = 'SUBNET_PEERING_ROUTE';
  
  public $destRange;
  
  public $direction;
  
  public $imported;
  
  public $nextHopRegion;
  
  public $priority;
  
  public $type;

  
  public function setDestRange($destRange)
  {
    $this->destRange = $destRange;
  }
  
  public function getDestRange()
  {
    return $this->destRange;
  }
  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
  
  public function setImported($imported)
  {
    $this->imported = $imported;
  }
  
  public function getImported()
  {
    return $this->imported;
  }
  
  public function setNextHopRegion($nextHopRegion)
  {
    $this->nextHopRegion = $nextHopRegion;
  }
  
  public function getNextHopRegion()
  {
    return $this->nextHopRegion;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PeeringRoute::class, 'Google_Service_VMwareEngine_PeeringRoute');
