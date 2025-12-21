<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ContainerPort extends \Google\Model
{
  
  public $containerPort;

  
  public function setContainerPort($containerPort)
  {
    $this->containerPort = $containerPort;
  }
  
  public function getContainerPort()
  {
    return $this->containerPort;
  }
}


class_alias(GoogleCloudMlV1ContainerPort::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ContainerPort');
