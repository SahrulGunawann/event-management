<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ExportIntentsResponse extends \Google\Model
{
  protected $intentsContentType = GoogleCloudDialogflowCxV3beta1InlineDestination::class;
  protected $intentsContentDataType = '';
  
  public $intentsUri;

  
  public function setIntentsContent(GoogleCloudDialogflowCxV3beta1InlineDestination $intentsContent)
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


class_alias(GoogleCloudDialogflowCxV3beta1ExportIntentsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ExportIntentsResponse');
