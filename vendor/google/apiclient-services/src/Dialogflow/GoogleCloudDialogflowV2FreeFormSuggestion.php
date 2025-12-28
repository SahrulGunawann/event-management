<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2FreeFormSuggestion extends \Google\Model
{
  
  public $response;

  
  public function setResponse($response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
}


class_alias(GoogleCloudDialogflowV2FreeFormSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2FreeFormSuggestion');
