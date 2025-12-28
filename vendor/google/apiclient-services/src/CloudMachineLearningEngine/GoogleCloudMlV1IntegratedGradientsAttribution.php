<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1IntegratedGradientsAttribution extends \Google\Model
{
  
  public $numIntegralSteps;

  
  public function setNumIntegralSteps($numIntegralSteps)
  {
    $this->numIntegralSteps = $numIntegralSteps;
  }
  
  public function getNumIntegralSteps()
  {
    return $this->numIntegralSteps;
  }
}


class_alias(GoogleCloudMlV1IntegratedGradientsAttribution::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1IntegratedGradientsAttribution');
