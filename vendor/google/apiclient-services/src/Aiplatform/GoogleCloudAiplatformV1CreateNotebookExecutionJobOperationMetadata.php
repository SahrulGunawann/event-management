<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CreateNotebookExecutionJobOperationMetadata extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1CreateNotebookExecutionJobOperationMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CreateNotebookExecutionJobOperationMetadata');
