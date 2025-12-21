<?php


namespace Google\Service\Texttospeech;

class SynthesizeLongAudioRequest extends \Google\Model
{
  protected $audioConfigType = AudioConfig::class;
  protected $audioConfigDataType = '';
  protected $inputType = SynthesisInput::class;
  protected $inputDataType = '';
  
  public $outputGcsUri;
  protected $voiceType = VoiceSelectionParams::class;
  protected $voiceDataType = '';

  
  public function setAudioConfig(AudioConfig $audioConfig)
  {
    $this->audioConfig = $audioConfig;
  }
  
  public function getAudioConfig()
  {
    return $this->audioConfig;
  }
  
  public function setInput(SynthesisInput $input)
  {
    $this->input = $input;
  }
  
  public function getInput()
  {
    return $this->input;
  }
  
  public function setOutputGcsUri($outputGcsUri)
  {
    $this->outputGcsUri = $outputGcsUri;
  }
  
  public function getOutputGcsUri()
  {
    return $this->outputGcsUri;
  }
  
  public function setVoice(VoiceSelectionParams $voice)
  {
    $this->voice = $voice;
  }
  
  public function getVoice()
  {
    return $this->voice;
  }
}


class_alias(SynthesizeLongAudioRequest::class, 'Google_Service_Texttospeech_SynthesizeLongAudioRequest');
