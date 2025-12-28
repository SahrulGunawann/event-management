<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CreateEndpointOperationMetadata extends \Google\Model
{
  
  public const DEPLOYMENT_STAGE_DEPLOYMENT_STAGE_UNSPECIFIED = 'DEPLOYMENT_STAGE_UNSPECIFIED';
  
  public const DEPLOYMENT_STAGE_STARTING_DEPLOYMENT = 'STARTING_DEPLOYMENT';
  
  public const DEPLOYMENT_STAGE_PREPARING_MODEL = 'PREPARING_MODEL';
  
  public const DEPLOYMENT_STAGE_CREATING_SERVING_CLUSTER = 'CREATING_SERVING_CLUSTER';
  
  public const DEPLOYMENT_STAGE_ADDING_NODES_TO_CLUSTER = 'ADDING_NODES_TO_CLUSTER';
  
  public const DEPLOYMENT_STAGE_GETTING_CONTAINER_IMAGE = 'GETTING_CONTAINER_IMAGE';
  
  public const DEPLOYMENT_STAGE_STARTING_MODEL_SERVER = 'STARTING_MODEL_SERVER';
  
  public const DEPLOYMENT_STAGE_FINISHING_UP = 'FINISHING_UP';
  
  public const DEPLOYMENT_STAGE_DEPLOYMENT_TERMINATED = 'DEPLOYMENT_TERMINATED';
  
  public const DEPLOYMENT_STAGE_SUCCESSFULLY_DEPLOYED = 'SUCCESSFULLY_DEPLOYED';
  
  public const DEPLOYMENT_STAGE_FAILED_TO_DEPLOY = 'FAILED_TO_DEPLOY';
  
  public $deploymentStage;
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';

  
  public function setDeploymentStage($deploymentStage)
  {
    $this->deploymentStage = $deploymentStage;
  }
  
  public function getDeploymentStage()
  {
    return $this->deploymentStage;
  }
  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1CreateEndpointOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CreateEndpointOperationMetadata');
