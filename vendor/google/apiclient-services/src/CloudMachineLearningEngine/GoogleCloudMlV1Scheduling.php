<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1Scheduling extends \Google\Model
{
  
  public $maxRunningTime;
  
  public $maxWaitTime;
  
  public $priority;

  
  public function setMaxRunningTime($maxRunningTime)
  {
    $this->maxRunningTime = $maxRunningTime;
  }
  
  public function getMaxRunningTime()
  {
    return $this->maxRunningTime;
  }
  
  public function setMaxWaitTime($maxWaitTime)
  {
    $this->maxWaitTime = $maxWaitTime;
  }
  
  public function getMaxWaitTime()
  {
    return $this->maxWaitTime;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
}


class_alias(GoogleCloudMlV1Scheduling::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1Scheduling');
