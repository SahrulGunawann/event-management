<?php


namespace Google\Service\Texttospeech;

class SynthesizeSpeechResponse extends \Google\Model
{
  
  public $audioContent;

  
  public function setAudioContent($audioContent)
  {
    $this->audioContent = $audioContent;
  }
  
  public function getAudioContent()
  {
    return $this->audioContent;
  }
}


class_alias(SynthesizeSpeechResponse::class, 'Google_Service_Texttospeech_SynthesizeSpeechResponse');
