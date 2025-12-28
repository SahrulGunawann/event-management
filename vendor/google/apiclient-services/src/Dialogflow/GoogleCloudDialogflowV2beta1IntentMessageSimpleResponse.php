<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageSimpleResponse extends \Google\Model
{
  
  public $displayText;
  
  public $ssml;
  
  public $textToSpeech;

  
  public function setDisplayText($displayText)
  {
    $this->displayText = $displayText;
  }
  
  public function getDisplayText()
  {
    return $this->displayText;
  }
  
  public function setSsml($ssml)
  {
    $this->ssml = $ssml;
  }
  
  public function getSsml()
  {
    return $this->ssml;
  }
  
  public function setTextToSpeech($textToSpeech)
  {
    $this->textToSpeech = $textToSpeech;
  }
  
  public function getTextToSpeech()
  {
    return $this->textToSpeech;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageSimpleResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageSimpleResponse');
