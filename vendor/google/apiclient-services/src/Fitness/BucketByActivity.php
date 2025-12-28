<?php


namespace Google\Service\Fitness;

class BucketByActivity extends \Google\Model
{
  
  public $activityDataSourceId;
  
  public $minDurationMillis;

  
  public function setActivityDataSourceId($activityDataSourceId)
  {
    $this->activityDataSourceId = $activityDataSourceId;
  }
  
  public function getActivityDataSourceId()
  {
    return $this->activityDataSourceId;
  }
  
  public function setMinDurationMillis($minDurationMillis)
  {
    $this->minDurationMillis = $minDurationMillis;
  }
  
  public function getMinDurationMillis()
  {
    return $this->minDurationMillis;
  }
}


class_alias(BucketByActivity::class, 'Google_Service_Fitness_BucketByActivity');
