<?php


namespace Google\Service\Compute;

class FutureReservationStatusExistingMatchingUsageInfo extends \Google\Model
{
  
  public $count;
  
  public $timestamp;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(FutureReservationStatusExistingMatchingUsageInfo::class, 'Google_Service_Compute_FutureReservationStatusExistingMatchingUsageInfo');
