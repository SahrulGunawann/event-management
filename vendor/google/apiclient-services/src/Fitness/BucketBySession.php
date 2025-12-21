<?php


namespace Google\Service\Fitness;

class BucketBySession extends \Google\Model
{
  
  public $minDurationMillis;

  
  public function setMinDurationMillis($minDurationMillis)
  {
    $this->minDurationMillis = $minDurationMillis;
  }
  
  public function getMinDurationMillis()
  {
    return $this->minDurationMillis;
  }
}


class_alias(BucketBySession::class, 'Google_Service_Fitness_BucketBySession');
