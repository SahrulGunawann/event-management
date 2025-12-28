<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReplicatedVoiceConfig extends \Google\Model
{
  
  public $mimeType;
  
  public $voiceSampleAudio;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setVoiceSampleAudio($voiceSampleAudio)
  {
    $this->voiceSampleAudio = $voiceSampleAudio;
  }
  
  public function getVoiceSampleAudio()
  {
    return $this->voiceSampleAudio;
  }
}


class_alias(GoogleCloudAiplatformV1ReplicatedVoiceConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReplicatedVoiceConfig');
