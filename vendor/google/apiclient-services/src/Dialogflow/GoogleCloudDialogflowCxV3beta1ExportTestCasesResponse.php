<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ExportTestCasesResponse extends \Google\Model
{
  
  public $content;
  
  public $gcsUri;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ExportTestCasesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ExportTestCasesResponse');
