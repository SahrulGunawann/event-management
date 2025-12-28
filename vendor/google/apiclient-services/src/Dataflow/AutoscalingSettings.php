<?php


namespace Google\Service\Dataflow;

class AutoscalingSettings extends \Google\Model
{
  
  public const ALGORITHM_AUTOSCALING_ALGORITHM_UNKNOWN = 'AUTOSCALING_ALGORITHM_UNKNOWN';
  
  public const ALGORITHM_AUTOSCALING_ALGORITHM_NONE = 'AUTOSCALING_ALGORITHM_NONE';
  
  public const ALGORITHM_AUTOSCALING_ALGORITHM_BASIC = 'AUTOSCALING_ALGORITHM_BASIC';
  
  public $algorithm;
  
  public $maxNumWorkers;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setMaxNumWorkers($maxNumWorkers)
  {
    $this->maxNumWorkers = $maxNumWorkers;
  }
  
  public function getMaxNumWorkers()
  {
    return $this->maxNumWorkers;
  }
}


class_alias(AutoscalingSettings::class, 'Google_Service_Dataflow_AutoscalingSettings');
