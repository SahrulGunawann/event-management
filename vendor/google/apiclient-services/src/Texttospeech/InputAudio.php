<?php


namespace Google\Service\Texttospeech;

class InputAudio extends \Google\Model
{
  protected $audioConfigType = InputAudioConfig::class;
  protected $audioConfigDataType = '';
  
  public $content;

  
  public function setAudioConfig(InputAudioConfig $audioConfig)
  {
    $this->audioConfig = $audioConfig;
  }
  
  public function getAudioConfig()
  {
    return $this->audioConfig;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
}


class_alias(InputAudio::class, 'Google_Service_Texttospeech_InputAudio');
