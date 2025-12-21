<?php


namespace Google\Service\Texttospeech;

class SynthesizeSpeechRequest extends \Google\Model
{
  protected $advancedVoiceOptionsType = AdvancedVoiceOptions::class;
  protected $advancedVoiceOptionsDataType = '';
  protected $audioConfigType = AudioConfig::class;
  protected $audioConfigDataType = '';
  protected $inputType = SynthesisInput::class;
  protected $inputDataType = '';
  protected $voiceType = VoiceSelectionParams::class;
  protected $voiceDataType = '';

  
  public function setAdvancedVoiceOptions(AdvancedVoiceOptions $advancedVoiceOptions)
  {
    $this->advancedVoiceOptions = $advancedVoiceOptions;
  }
  
  public function getAdvancedVoiceOptions()
  {
    return $this->advancedVoiceOptions;
  }
  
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
  
  public function setVoice(VoiceSelectionParams $voice)
  {
    $this->voice = $voice;
  }
  
  public function getVoice()
  {
    return $this->voice;
  }
}


class_alias(SynthesizeSpeechRequest::class, 'Google_Service_Texttospeech_SynthesizeSpeechRequest');
