<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ResponseMessageOutputAudioText extends \Google\Model
{
  
  public $allowPlaybackInterruption;
  
  public $ssml;
  
  public $text;

  
  public function setAllowPlaybackInterruption($allowPlaybackInterruption)
  {
    $this->allowPlaybackInterruption = $allowPlaybackInterruption;
  }
  
  public function getAllowPlaybackInterruption()
  {
    return $this->allowPlaybackInterruption;
  }
  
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


class_alias(GoogleCloudDialogflowCxV3ResponseMessageOutputAudioText::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ResponseMessageOutputAudioText');
