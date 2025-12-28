<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ProbeGrpcAction extends \Google\Model
{
  
  public $port;
  
  public $service;

  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleCloudAiplatformV1ProbeGrpcAction::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ProbeGrpcAction');
