<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ManualScaling extends \Google\Model
{
  
  public $nodes;

  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
}


class_alias(GoogleCloudMlV1ManualScaling::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ManualScaling');
