<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PrebuiltVoiceConfig extends \Google\Model
{
  
  public $voiceName;

  
  public function setVoiceName($voiceName)
  {
    $this->voiceName = $voiceName;
  }
  
  public function getVoiceName()
  {
    return $this->voiceName;
  }
}


class_alias(GoogleCloudAiplatformV1PrebuiltVoiceConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PrebuiltVoiceConfig');
