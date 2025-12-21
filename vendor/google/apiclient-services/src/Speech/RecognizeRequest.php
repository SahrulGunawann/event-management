<?php


namespace Google\Service\Speech;

class RecognizeRequest extends \Google\Model
{
  protected $audioType = RecognitionAudio::class;
  protected $audioDataType = '';
  protected $configType = RecognitionConfig::class;
  protected $configDataType = '';

  
  public function setAudio(RecognitionAudio $audio)
  {
    $this->audio = $audio;
  }
  
  public function getAudio()
  {
    return $this->audio;
  }
  
  public function setConfig(RecognitionConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
}


class_alias(RecognizeRequest::class, 'Google_Service_Speech_RecognizeRequest');
