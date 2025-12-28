<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1AudioInput extends \Google\Model
{
  
  public $audio;
  protected $configType = GoogleCloudDialogflowCxV3beta1InputAudioConfig::class;
  protected $configDataType = '';

  
  public function setAudio($audio)
  {
    $this->audio = $audio;
  }
  
  public function getAudio()
  {
    return $this->audio;
  }
  
  public function setConfig(GoogleCloudDialogflowCxV3beta1InputAudioConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1AudioInput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1AudioInput');
