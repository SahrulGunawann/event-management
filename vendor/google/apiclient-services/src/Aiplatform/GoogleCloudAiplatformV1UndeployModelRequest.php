<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UndeployModelRequest extends \Google\Model
{
  
  public $deployedModelId;
  
  public $trafficSplit;

  
  public function setDeployedModelId($deployedModelId)
  {
    $this->deployedModelId = $deployedModelId;
  }
  
  public function getDeployedModelId()
  {
    return $this->deployedModelId;
  }
  
  public function setTrafficSplit($trafficSplit)
  {
    $this->trafficSplit = $trafficSplit;
  }
  
  public function getTrafficSplit()
  {
    return $this->trafficSplit;
  }
}


class_alias(GoogleCloudAiplatformV1UndeployModelRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UndeployModelRequest');
