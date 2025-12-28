<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UpdateFeatureOnlineStoreOperationMetadata extends \Google\Model
{
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';

  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1UpdateFeatureOnlineStoreOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UpdateFeatureOnlineStoreOperationMetadata');
