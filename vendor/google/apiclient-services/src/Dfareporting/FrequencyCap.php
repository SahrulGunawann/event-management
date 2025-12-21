<?php


namespace Google\Service\Dfareporting;

class FrequencyCap extends \Google\Model
{
  
  public $duration;
  
  public $impressions;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setImpressions($impressions)
  {
    $this->impressions = $impressions;
  }
  
  public function getImpressions()
  {
    return $this->impressions;
  }
}


class_alias(FrequencyCap::class, 'Google_Service_Dfareporting_FrequencyCap');
