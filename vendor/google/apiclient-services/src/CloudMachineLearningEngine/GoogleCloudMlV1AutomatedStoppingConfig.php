<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1AutomatedStoppingConfig extends \Google\Model
{
  protected $decayCurveStoppingConfigType = GoogleCloudMlV1AutomatedStoppingConfigDecayCurveAutomatedStoppingConfig::class;
  protected $decayCurveStoppingConfigDataType = '';
  protected $medianAutomatedStoppingConfigType = GoogleCloudMlV1AutomatedStoppingConfigMedianAutomatedStoppingConfig::class;
  protected $medianAutomatedStoppingConfigDataType = '';

  
  public function setDecayCurveStoppingConfig(GoogleCloudMlV1AutomatedStoppingConfigDecayCurveAutomatedStoppingConfig $decayCurveStoppingConfig)
  {
    $this->decayCurveStoppingConfig = $decayCurveStoppingConfig;
  }
  
  public function getDecayCurveStoppingConfig()
  {
    return $this->decayCurveStoppingConfig;
  }
  
  public function setMedianAutomatedStoppingConfig(GoogleCloudMlV1AutomatedStoppingConfigMedianAutomatedStoppingConfig $medianAutomatedStoppingConfig)
  {
    $this->medianAutomatedStoppingConfig = $medianAutomatedStoppingConfig;
  }
  
  public function getMedianAutomatedStoppingConfig()
  {
    return $this->medianAutomatedStoppingConfig;
  }
}


class_alias(GoogleCloudMlV1AutomatedStoppingConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1AutomatedStoppingConfig');
