<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SpeakerVoiceConfig extends \Google\Model
{
  
  public $speaker;
  protected $voiceConfigType = GoogleCloudAiplatformV1VoiceConfig::class;
  protected $voiceConfigDataType = '';

  
  public function setSpeaker($speaker)
  {
    $this->speaker = $speaker;
  }
  
  public function getSpeaker()
  {
    return $this->speaker;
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


class_alias(GoogleCloudAiplatformV1SpeakerVoiceConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SpeakerVoiceConfig');
