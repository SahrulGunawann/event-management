<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1AutomatedStoppingConfigDecayCurveAutomatedStoppingConfig extends \Google\Model
{
  
  public $useElapsedTime;

  
  public function setUseElapsedTime($useElapsedTime)
  {
    $this->useElapsedTime = $useElapsedTime;
  }
  
  public function getUseElapsedTime()
  {
    return $this->useElapsedTime;
  }
}


class_alias(GoogleCloudMlV1AutomatedStoppingConfigDecayCurveAutomatedStoppingConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1AutomatedStoppingConfigDecayCurveAutomatedStoppingConfig');
