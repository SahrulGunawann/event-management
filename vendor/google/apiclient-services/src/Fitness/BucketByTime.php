<?php


namespace Google\Service\Fitness;

class BucketByTime extends \Google\Model
{
  
  public $durationMillis;
  protected $periodType = BucketByTimePeriod::class;
  protected $periodDataType = '';

  
  public function setDurationMillis($durationMillis)
  {
    $this->durationMillis = $durationMillis;
  }
  
  public function getDurationMillis()
  {
    return $this->durationMillis;
  }
  
  public function setPeriod(BucketByTimePeriod $period)
  {
    $this->period = $period;
  }
  
  public function getPeriod()
  {
    return $this->period;
  }
}


class_alias(BucketByTime::class, 'Google_Service_Fitness_BucketByTime');
