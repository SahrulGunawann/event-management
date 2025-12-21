<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CreateDeploymentResourcePoolRequest extends \Google\Model
{
  protected $deploymentResourcePoolType = GoogleCloudAiplatformV1DeploymentResourcePool::class;
  protected $deploymentResourcePoolDataType = '';
  
  public $deploymentResourcePoolId;

  
  public function setDeploymentResourcePool(GoogleCloudAiplatformV1DeploymentResourcePool $deploymentResourcePool)
  {
    $this->deploymentResourcePool = $deploymentResourcePool;
  }
  
  public function getDeploymentResourcePool()
  {
    return $this->deploymentResourcePool;
  }
  
  public function setDeploymentResourcePoolId($deploymentResourcePoolId)
  {
    $this->deploymentResourcePoolId = $deploymentResourcePoolId;
  }
  
  public function getDeploymentResourcePoolId()
  {
    return $this->deploymentResourcePoolId;
  }
}


class_alias(GoogleCloudAiplatformV1CreateDeploymentResourcePoolRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CreateDeploymentResourcePoolRequest');
