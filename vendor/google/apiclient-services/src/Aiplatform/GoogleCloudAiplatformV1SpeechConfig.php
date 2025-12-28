<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SpeechConfig extends \Google\Model
{
  
  public $languageCode;
  protected $multiSpeakerVoiceConfigType = GoogleCloudAiplatformV1MultiSpeakerVoiceConfig::class;
  protected $multiSpeakerVoiceConfigDataType = '';
  protected $voiceConfigType = GoogleCloudAiplatformV1VoiceConfig::class;
  protected $voiceConfigDataType = '';

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setMultiSpeakerVoiceConfig(GoogleCloudAiplatformV1MultiSpeakerVoiceConfig $multiSpeakerVoiceConfig)
  {
    $this->multiSpeakerVoiceConfig = $multiSpeakerVoiceConfig;
  }
  
  public function getMultiSpeakerVoiceConfig()
  {
    return $this->multiSpeakerVoiceConfig;
  }
  
  public function setVoiceConfig(GoogleCloudAiplatformV1VoiceConfig $voiceConfig)
  {
    $this->voiceConfig = $voiceConfig;
  }
  
  public function getVoiceConfig()
  {
    return $this->voiceConfig;
  }
}


class_alias(GoogleCloudAiplatformV1SpeechConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SpeechConfig');
