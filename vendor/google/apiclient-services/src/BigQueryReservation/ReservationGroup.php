<?php


namespace Google\Service\BigQueryReservation;

class ReservationGroup extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ReservationGroup::class, 'Google_Service_BigQueryReservation_ReservationGroup');
