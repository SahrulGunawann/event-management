<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListDeploymentResourcePoolsResponse extends \Google\Collection
{
  protected $collection_key = 'deploymentResourcePools';
  protected $deploymentResourcePoolsType = GoogleCloudAiplatformV1DeploymentResourcePool::class;
  protected $deploymentResourcePoolsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeploymentResourcePools($deploymentResourcePools)
  {
    $this->deploymentResourcePools = $deploymentResourcePools;
  }
  
  public function getDeploymentResourcePools()
  {
    return $this->deploymentResourcePools;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudAiplatformV1ListDeploymentResourcePoolsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListDeploymentResourcePoolsResponse');
