<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UpdateIndexOperationMetadata extends \Google\Model
{
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';
  protected $nearestNeighborSearchOperationMetadataType = GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadata::class;
  protected $nearestNeighborSearchOperationMetadataDataType = '';

  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
  
  public function setNearestNeighborSearchOperationMetadata(GoogleCloudAiplatformV1NearestNeighborSearchOperationMetadata $nearestNeighborSearchOperationMetadata)
  {
    $this->nearestNeighborSearchOperationMetadata = $nearestNeighborSearchOperationMetadata;
  }
  
  public function getNearestNeighborSearchOperationMetadata()
  {
    return $this->nearestNeighborSearchOperationMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1UpdateIndexOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UpdateIndexOperationMetadata');
