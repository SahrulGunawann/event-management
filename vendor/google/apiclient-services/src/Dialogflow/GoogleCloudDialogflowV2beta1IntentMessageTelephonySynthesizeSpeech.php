<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageTelephonySynthesizeSpeech extends \Google\Model
{
  
  public $ssml;
  
  public $text;

  
  public function setSsml($ssml)
  {
    $this->ssml = $ssml;
  }
  
  public function getSsml()
  {
    return $this->ssml;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageTelephonySynthesizeSpeech::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageTelephonySynthesizeSpeech');
