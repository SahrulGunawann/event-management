<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1SampledShapleyAttribution extends \Google\Model
{
  
  public $numPaths;

  
  public function setNumPaths($numPaths)
  {
    $this->numPaths = $numPaths;
  }
  
  public function getNumPaths()
  {
    return $this->numPaths;
  }
}


class_alias(GoogleCloudMlV1SampledShapleyAttribution::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1SampledShapleyAttribution');
