<?php


namespace Google\Service\BigQueryReservation;

class Autoscale extends \Google\Model
{
  
  public $currentSlots;
  
  public $maxSlots;

  
  public function setCurrentSlots($currentSlots)
  {
    $this->currentSlots = $currentSlots;
  }
  
  public function getCurrentSlots()
  {
    return $this->currentSlots;
  }
  
  public function setMaxSlots($maxSlots)
  {
    $this->maxSlots = $maxSlots;
  }
  
  public function getMaxSlots()
  {
    return $this->maxSlots;
  }
}


class_alias(Autoscale::class, 'Google_Service_BigQueryReservation_Autoscale');
