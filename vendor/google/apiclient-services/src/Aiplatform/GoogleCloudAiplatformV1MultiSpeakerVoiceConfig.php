<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MultiSpeakerVoiceConfig extends \Google\Collection
{
  protected $collection_key = 'speakerVoiceConfigs';
  protected $speakerVoiceConfigsType = GoogleCloudAiplatformV1SpeakerVoiceConfig::class;
  protected $speakerVoiceConfigsDataType = 'array';

  
  public function setSpeakerVoiceConfigs($speakerVoiceConfigs)
  {
    $this->speakerVoiceConfigs = $speakerVoiceConfigs;
  }
  
  public function getSpeakerVoiceConfigs()
  {
    return $this->speakerVoiceConfigs;
  }
}


class_alias(GoogleCloudAiplatformV1MultiSpeakerVoiceConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MultiSpeakerVoiceConfig');
