<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SpeechToTextSettings extends \Google\Model
{
  
  public $enableSpeechAdaptation;

  
  public function setEnableSpeechAdaptation($enableSpeechAdaptation)
  {
    $this->enableSpeechAdaptation = $enableSpeechAdaptation;
  }
  
  public function getEnableSpeechAdaptation()
  {
    return $this->enableSpeechAdaptation;
  }
}


class_alias(GoogleCloudDialogflowCxV3SpeechToTextSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SpeechToTextSettings');
