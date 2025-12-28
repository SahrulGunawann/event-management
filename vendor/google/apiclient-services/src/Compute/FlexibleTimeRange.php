<?php


namespace Google\Service\Compute;

class FlexibleTimeRange extends \Google\Model
{
  
  public $maxDuration;
  
  public $minDuration;
  
  public $startTimeNotEarlierThan;
  
  public $startTimeNotLaterThan;

  
  public function setMaxDuration($maxDuration)
  {
    $this->maxDuration = $maxDuration;
  }
  
  public function getMaxDuration()
  {
    return $this->maxDuration;
  }
  
  public function setMinDuration($minDuration)
  {
    $this->minDuration = $minDuration;
  }
  
  public function getMinDuration()
  {
    return $this->minDuration;
  }
  
  public function setStartTimeNotEarlierThan($startTimeNotEarlierThan)
  {
    $this->startTimeNotEarlierThan = $startTimeNotEarlierThan;
  }
  
  public function getStartTimeNotEarlierThan()
  {
    return $this->startTimeNotEarlierThan;
  }
  
  public function setStartTimeNotLaterThan($startTimeNotLaterThan)
  {
    $this->startTimeNotLaterThan = $startTimeNotLaterThan;
  }
  
  public function getStartTimeNotLaterThan()
  {
    return $this->startTimeNotLaterThan;
  }
}


class_alias(FlexibleTimeRange::class, 'Google_Service_Compute_FlexibleTimeRange');
