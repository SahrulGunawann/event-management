<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV3alpha1ImportDocumentsOperationMetadata extends \Google\Model
{
  protected $genericMetadataType = GoogleCloudDialogflowV3alpha1GenericKnowledgeOperationMetadata::class;
  protected $genericMetadataDataType = '';

  
  public function setGenericMetadata(GoogleCloudDialogflowV3alpha1GenericKnowledgeOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
}


class_alias(GoogleCloudDialogflowV3alpha1ImportDocumentsOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV3alpha1ImportDocumentsOperationMetadata');
