<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SuggestTrialsMetadata extends \Google\Model
{
  
  public $clientId;
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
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


class_alias(GoogleCloudAiplatformV1SuggestTrialsMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SuggestTrialsMetadata');
