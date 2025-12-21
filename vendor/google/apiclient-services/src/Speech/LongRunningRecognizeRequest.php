<?php


namespace Google\Service\Speech;

class LongRunningRecognizeRequest extends \Google\Model
{
  protected $audioType = RecognitionAudio::class;
  protected $audioDataType = '';
  protected $configType = RecognitionConfig::class;
  protected $configDataType = '';
  protected $outputConfigType = TranscriptOutputConfig::class;
  protected $outputConfigDataType = '';

  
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
  
  public function setOutputConfig(TranscriptOutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(LongRunningRecognizeRequest::class, 'Google_Service_Speech_LongRunningRecognizeRequest');
