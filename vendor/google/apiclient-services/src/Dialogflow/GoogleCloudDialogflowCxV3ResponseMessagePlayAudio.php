<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ResponseMessagePlayAudio extends \Google\Model
{
  
  public $allowPlaybackInterruption;
  
  public $audioUri;

  
  public function setAllowPlaybackInterruption($allowPlaybackInterruption)
  {
    $this->allowPlaybackInterruption = $allowPlaybackInterruption;
  }
  
  public function getAllowPlaybackInterruption()
  {
    return $this->allowPlaybackInterruption;
  }
  
  public function setAudioUri($audioUri)
  {
    $this->audioUri = $audioUri;
  }
  
  public function getAudioUri()
  {
    return $this->audioUri;
  }
}


class_alias(GoogleCloudDialogflowCxV3ResponseMessagePlayAudio::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ResponseMessagePlayAudio');
