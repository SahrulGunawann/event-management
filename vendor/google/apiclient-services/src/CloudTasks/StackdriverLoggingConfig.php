<?php


namespace Google\Service\CloudTasks;

class StackdriverLoggingConfig extends \Google\Model
{
  
  public $samplingRatio;

  public function setSamplingRatio($samplingRatio)
  {
    $this->samplingRatio = $samplingRatio;
  }
  public function getSamplingRatio()
  {
    return $this->samplingRatio;
  }
}


class_alias(StackdriverLoggingConfig::class, 'Google_Service_CloudTasks_StackdriverLoggingConfig');
