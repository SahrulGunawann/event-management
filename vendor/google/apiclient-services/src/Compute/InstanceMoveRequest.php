<?php


namespace Google\Service\Compute;

class InstanceMoveRequest extends \Google\Model
{
  
  public $destinationZone;
  
  public $targetInstance;

  
  public function setDestinationZone($destinationZone)
  {
    $this->destinationZone = $destinationZone;
  }
  
  public function getDestinationZone()
  {
    return $this->destinationZone;
  }
  
  public function setTargetInstance($targetInstance)
  {
    $this->targetInstance = $targetInstance;
  }
  
  public function getTargetInstance()
  {
    return $this->targetInstance;
  }
}


class_alias(InstanceMoveRequest::class, 'Google_Service_Compute_InstanceMoveRequest');
