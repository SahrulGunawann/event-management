<?php


namespace Google\Service\Compute;

class MachineTypeAccelerators extends \Google\Model
{
  
  public $guestAcceleratorCount;
  
  public $guestAcceleratorType;

  
  public function setGuestAcceleratorCount($guestAcceleratorCount)
  {
    $this->guestAcceleratorCount = $guestAcceleratorCount;
  }
  
  public function getGuestAcceleratorCount()
  {
    return $this->guestAcceleratorCount;
  }
  
  public function setGuestAcceleratorType($guestAcceleratorType)
  {
    $this->guestAcceleratorType = $guestAcceleratorType;
  }
  
  public function getGuestAcceleratorType()
  {
    return $this->guestAcceleratorType;
  }
}


class_alias(MachineTypeAccelerators::class, 'Google_Service_Compute_MachineTypeAccelerators');
