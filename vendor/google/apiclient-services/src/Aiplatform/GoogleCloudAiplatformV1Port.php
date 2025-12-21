<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Port extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1Port::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Port');
