<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExportEntityTypesResponse extends \Google\Model
{
  protected $entityTypesContentType = GoogleCloudDialogflowCxV3InlineDestination::class;
  protected $entityTypesContentDataType = '';
  
  public $entityTypesUri;

  
  public function setEntityTypesContent(GoogleCloudDialogflowCxV3InlineDestination $entityTypesContent)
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


class_alias(GoogleCloudDialogflowCxV3ExportEntityTypesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExportEntityTypesResponse');
