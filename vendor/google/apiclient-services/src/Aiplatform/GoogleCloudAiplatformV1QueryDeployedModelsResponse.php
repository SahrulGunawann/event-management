<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1QueryDeployedModelsResponse extends \Google\Collection
{
  protected $collection_key = 'deployedModels';
  protected $deployedModelRefsType = GoogleCloudAiplatformV1DeployedModelRef::class;
  protected $deployedModelRefsDataType = 'array';
  protected $deployedModelsType = GoogleCloudAiplatformV1DeployedModel::class;
  protected $deployedModelsDataType = 'array';
  
  public $nextPageToken;
  
  public $totalDeployedModelCount;
  
  public $totalEndpointCount;

  
  public function setDeployedModelRefs($deployedModelRefs)
  {
    $this->deployedModelRefs = $deployedModelRefs;
  }
  
  public function getDeployedModelRefs()
  {
    return $this->deployedModelRefs;
  }
  
  public function setDeployedModels($deployedModels)
  {
    $this->deployedModels = $deployedModels;
  }
  
  public function getDeployedModels()
  {
    return $this->deployedModels;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalDeployedModelCount($totalDeployedModelCount)
  {
    $this->totalDeployedModelCount = $totalDeployedModelCount;
  }
  
  public function getTotalDeployedModelCount()
  {
    return $this->totalDeployedModelCount;
  }
  
  public function setTotalEndpointCount($totalEndpointCount)
  {
    $this->totalEndpointCount = $totalEndpointCount;
  }
  
  public function getTotalEndpointCount()
  {
    return $this->totalEndpointCount;
  }
}


class_alias(GoogleCloudAiplatformV1QueryDeployedModelsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1QueryDeployedModelsResponse');
