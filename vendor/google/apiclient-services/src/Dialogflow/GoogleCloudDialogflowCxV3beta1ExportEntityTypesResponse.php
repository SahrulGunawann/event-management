<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ExportEntityTypesResponse extends \Google\Model
{
  protected $entityTypesContentType = GoogleCloudDialogflowCxV3beta1InlineDestination::class;
  protected $entityTypesContentDataType = '';
  
  public $entityTypesUri;

  
  public function setEntityTypesContent(GoogleCloudDialogflowCxV3beta1InlineDestination $entityTypesContent)
  {
    $this->entityTypesContent = $entityTypesContent;
  }
  
  public function getEntityTypesContent()
  {
    return $this->entityTypesContent;
  }
  
  public function setEntityTypesUri($entityTypesUri)
  {
    $this->entityTypesUri = $entityTypesUri;
  }
  
  public function getEntityTypesUri()
  {
    return $this->entityTypesUri;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ExportEntityTypesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ExportEntityTypesResponse');
