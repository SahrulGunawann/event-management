<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ReloadDocumentOperationMetadata extends \Google\Model
{
  protected $genericMetadataType = GoogleCloudDialogflowCxV3GenericKnowledgeOperationMetadata::class;
  protected $genericMetadataDataType = '';

  
  public function setGenericMetadata(GoogleCloudDialogflowCxV3GenericKnowledgeOperationMetadata $genericMetadata)
  {
    $this->genericMetadata = $genericMetadata;
  }
  
  public function getGenericMetadata()
  {
    return $this->genericMetadata;
  }
}


class_alias(GoogleCloudDialogflowCxV3ReloadDocumentOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ReloadDocumentOperationMetadata');
