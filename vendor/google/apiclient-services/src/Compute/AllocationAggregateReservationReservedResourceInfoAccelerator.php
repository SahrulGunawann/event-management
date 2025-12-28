<?php


namespace Google\Service\Compute;

class AllocationAggregateReservationReservedResourceInfoAccelerator extends \Google\Model
{
  
  public $acceleratorCount;
  
  public $acceleratorType;

  
  public function setAcceleratorCount($acceleratorCount)
  {
    $this->acceleratorCount = $acceleratorCount;
  }
  
  public function getAcceleratorCount()
  {
    return $this->acceleratorCount;
  }
  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
}


class_alias(AllocationAggregateReservationReservedResourceInfoAccelerator::class, 'Google_Service_Compute_AllocationAggregateReservationReservedResourceInfoAccelerator');
