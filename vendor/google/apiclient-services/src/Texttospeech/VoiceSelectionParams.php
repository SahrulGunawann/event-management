<?php


namespace Google\Service\Texttospeech;

class VoiceSelectionParams extends \Google\Model
{
  
  public const SSML_GENDER_SSML_VOICE_GENDER_UNSPECIFIED = 'SSML_VOICE_GENDER_UNSPECIFIED';
  
  public const SSML_GENDER_MALE = 'MALE';
  
  public const SSML_GENDER_FEMALE = 'FEMALE';
  
  public const SSML_GENDER_NEUTRAL = 'NEUTRAL';
  protected $customVoiceType = CustomVoiceParams::class;
  protected $customVoiceDataType = '';
  
  public $languageCode;
  
  public $modelName;
  protected $multiSpeakerVoiceConfigType = MultiSpeakerVoiceConfig::class;
  protected $multiSpeakerVoiceConfigDataType = '';
  
  public $name;
  
  public $ssmlGender;
  protected $voiceCloneType = VoiceCloneParams::class;
  protected $voiceCloneDataType = '';

  
  public function setCustomVoice(CustomVoiceParams $customVoice)
  {
    $this->customVoice = $customVoice;
  }
  
  public function getCustomVoice()
  {
    return $this->customVoice;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setModelName($modelName)
  {
    $this->modelName = $modelName;
  }
  
  public function getModelName()
  {
    return $this->modelName;
  }
  
  public function setMultiSpeakerVoiceConfig(MultiSpeakerVoiceConfig $multiSpeakerVoiceConfig)
  {
    $this->multiSpeakerVoiceConfig = $multiSpeakerVoiceConfig;
  }
  
  public function getMultiSpeakerVoiceConfig()
  {
    return $this->multiSpeakerVoiceConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSsmlGender($ssmlGender)
  {
    $this->ssmlGender = $ssmlGender;
  }
  
  public function getSsmlGender()
  {
    return $this->ssmlGender;
  }
  
  public function setVoiceClone(VoiceCloneParams $voiceClone)
  {
    $this->voiceClone = $voiceClone;
  }
  
  public function getVoiceClone()
  {
    return $this->voiceClone;
  }
}


class_alias(VoiceSelectionParams::class, 'Google_Service_Texttospeech_VoiceSelectionParams');
