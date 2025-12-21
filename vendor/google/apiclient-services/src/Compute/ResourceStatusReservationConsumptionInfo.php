<?php


namespace Google\Service\Compute;

class ResourceStatusReservationConsumptionInfo extends \Google\Model
{
  
  public $consumedReservation;

  
  public function setConsumedReservation($consumedReservation)
  {
    $this->consumedReservation = $consumedReservation;
  }
  
  public function getConsumedReservation()
  {
    return $this->consumedReservation;
  }
}


class_alias(ResourceStatusReservationConsumptionInfo::class, 'Google_Service_Compute_ResourceStatusReservationConsumptionInfo');
