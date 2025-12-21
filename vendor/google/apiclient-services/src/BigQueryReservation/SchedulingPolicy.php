<?php


namespace Google\Service\BigQueryReservation;

class SchedulingPolicy extends \Google\Model
{
  
  public $concurrency;
  
  public $maxSlots;

  
  public function setConcurrency($concurrency)
  {
    $this->concurrency = $concurrency;
  }
  
  public function getConcurrency()
  {
    return $this->concurrency;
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


class_alias(SchedulingPolicy::class, 'Google_Service_BigQueryReservation_SchedulingPolicy');
