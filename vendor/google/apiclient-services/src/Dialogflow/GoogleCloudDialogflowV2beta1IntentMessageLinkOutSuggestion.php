<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageLinkOutSuggestion extends \Google\Model
{
  
  public $destinationName;
  
  public $uri;

  
  public function setDestinationName($destinationName)
  {
    $this->destinationName = $destinationName;
  }
  
  public function getDestinationName()
  {
    return $this->destinationName;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageLinkOutSuggestion::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageLinkOutSuggestion');
