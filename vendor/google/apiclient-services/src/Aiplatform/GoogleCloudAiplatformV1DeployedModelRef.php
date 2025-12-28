<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployedModelRef extends \Google\Model
{
  
  public $checkpointId;
  
  public $deployedModelId;
  
  public $endpoint;

  
  public function setCheckpointId($checkpointId)
  {
    $this->checkpointId = $checkpointId;
  }
  
  public function getCheckpointId()
  {
    return $this->checkpointId;
  }
  
  public function setDeployedModelId($deployedModelId)
  {
    $this->deployedModelId = $deployedModelId;
  }
  
  public function getDeployedModelId()
  {
    return $this->deployedModelId;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
}


class_alias(GoogleCloudAiplatformV1DeployedModelRef::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployedModelRef');
