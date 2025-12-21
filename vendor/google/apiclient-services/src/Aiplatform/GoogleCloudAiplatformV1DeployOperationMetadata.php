<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployOperationMetadata extends \Google\Model
{
  
  public $destination;
  protected $genericMetadataType = GoogleCloudAiplatformV1GenericOperationMetadata::class;
  protected $genericMetadataDataType = '';
  
  public $modelId;
  
  public $projectNumber;
  
  public $publisherModel;

  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setGenericMetadata(GoogleCloudAiplatformV1GenericOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
  }
  
  public function setProjectNumber($projectNumber)
  {
    $this->projectNumber = $projectNumber;
  }
  
  public function getProjectNumber()
  {
    return $this->projectNumber;
  }
  
  public function setPublisherModel($publisherModel)
  {
    $this->publisherModel = $publisherModel;
  }
  
  public function getPublisherModel()
  {
    return $this->publisherModel;
  }
}


class_alias(GoogleCloudAiplatformV1DeployOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployOperationMetadata');
