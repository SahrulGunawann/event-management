<?php


namespace Google\Service\Compute;

class DiskMoveRequest extends \Google\Model
{
  
  public $destinationZone;
  
  public $targetDisk;

  
  public function setDestinationZone($destinationZone)
  {
    $this->destinationZone = $destinationZone;
  }
  
  public function getDestinationZone()
  {
    return $this->destinationZone;
  }
  
  public function setTargetDisk($targetDisk)
  {
    $this->targetDisk = $targetDisk;
  }
  
  public function getTargetDisk()
  {
    return $this->targetDisk;
  }
}


class_alias(DiskMoveRequest::class, 'Google_Service_Compute_DiskMoveRequest');
