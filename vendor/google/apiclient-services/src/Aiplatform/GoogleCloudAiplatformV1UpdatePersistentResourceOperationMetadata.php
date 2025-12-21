<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UpdatePersistentResourceOperationMetadata extends \Google\Model
{
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';
  
  public $progressMessage;

  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
  
  public function setProgressMessage($progressMessage)
  {
    $this->progressMessage = $progressMessage;
  }
  
  public function getProgressMessage()
  {
    return $this->progressMessage;
  }
}


class_alias(GoogleCloudAiplatformV1UpdatePersistentResourceOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UpdatePersistentResourceOperationMetadata');
