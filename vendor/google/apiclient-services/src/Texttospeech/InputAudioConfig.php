<?php


namespace Google\Service\Texttospeech;

class InputAudioConfig extends \Google\Model
{
  
  public $audioEncoding;
  
  public $sampleRateHertz;

  
  public function setAudioEncoding($audioEncoding)
  {
    $this->audioEncoding = $audioEncoding;
  }
  
  public function getAudioEncoding()
  {
    return $this->audioEncoding;
  }
  
  public function setSampleRateHertz($sampleRateHertz)
  {
    $this->sampleRateHertz = $sampleRateHertz;
  }
  
  public function getSampleRateHertz()
  {
    return $this->sampleRateHertz;
  }
}


class_alias(InputAudioConfig::class, 'Google_Service_Texttospeech_InputAudioConfig');
