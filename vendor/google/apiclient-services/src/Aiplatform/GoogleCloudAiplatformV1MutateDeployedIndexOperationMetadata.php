<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MutateDeployedIndexOperationMetadata extends \Google\Model
{
  
  public $deployedIndexId;
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';

  
  public function setDeployedIndexId($deployedIndexId)
  {
    $this->deployedIndexId = $deployedIndexId;
  }
  
  public function getDeployedIndexId()
  {
    return $this->deployedIndexId;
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


class_alias(GoogleCloudAiplatformV1MutateDeployedIndexOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MutateDeployedIndexOperationMetadata');
