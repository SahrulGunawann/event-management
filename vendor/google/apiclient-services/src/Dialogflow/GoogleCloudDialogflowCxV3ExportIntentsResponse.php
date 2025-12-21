<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExportIntentsResponse extends \Google\Model
{
  protected $intentsContentType = GoogleCloudDialogflowCxV3InlineDestination::class;
  protected $intentsContentDataType = '';
  
  public $intentsUri;

  
  public function setIntentsContent(GoogleCloudDialogflowCxV3InlineDestination $intentsContent)
  {
    $this->intentsContent = $intentsContent;
  }
  
  public function getIntentsContent()
  {
    return $this->intentsContent;
  }
  
  public function setIntentsUri($intentsUri)
  {
    $this->intentsUri = $intentsUri;
  }
  
  public function getIntentsUri()
  {
    return $this->intentsUri;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExportIntentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExportIntentsResponse');
