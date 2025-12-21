<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageTelephonyPlayAudio extends \Google\Model
{
  
  public $audioUri;

  
  public function setAudioUri($audioUri)
  {
    $this->audioUri = $audioUri;
  }
  
  public function getAudioUri()
  {
    return $this->audioUri;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageTelephonyPlayAudio::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageTelephonyPlayAudio');
