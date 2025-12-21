<?php


namespace Google\Service\PubsubLite;

class ReservationConfig extends \Google\Model
{
  
  public $throughputReservation;

  
  public function setThroughputReservation($throughputReservation)
  {
    $this->throughputReservation = $throughputReservation;
  }
  
  public function getThroughputReservation()
  {
    return $this->throughputReservation;
  }
}


class_alias(ReservationConfig::class, 'Google_Service_PubsubLite_ReservationConfig');
