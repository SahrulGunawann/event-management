<?php


namespace Google\Service\Compute;

class AllocationAggregateReservationReservedResourceInfo extends \Google\Model
{
  protected $acceleratorType = AllocationAggregateReservationReservedResourceInfoAccelerator::class;
  protected $acceleratorDataType = '';

  
  public function setAccelerator(AllocationAggregateReservationReservedResourceInfoAccelerator $accelerator)
  {
    $this->accelerator = $accelerator;
  }
  
  public function getAccelerator()
  {
    return $this->accelerator;
  }
}


class_alias(AllocationAggregateReservationReservedResourceInfo::class, 'Google_Service_Compute_AllocationAggregateReservationReservedResourceInfo');
