<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1VoiceConfig extends \Google\Model
{
  protected $prebuiltVoiceConfigType = GoogleCloudAiplatformV1PrebuiltVoiceConfig::class;
  protected $prebuiltVoiceConfigDataType = '';
  protected $replicatedVoiceConfigType = GoogleCloudAiplatformV1ReplicatedVoiceConfig::class;
  protected $replicatedVoiceConfigDataType = '';

  
  public function setPrebuiltVoiceConfig(GoogleCloudAiplatformV1PrebuiltVoiceConfig $prebuiltVoiceConfig)
  {
    $this->prebuiltVoiceConfig = $prebuiltVoiceConfig;
  }
  
  public function getPrebuiltVoiceConfig()
  {
    return $this->prebuiltVoiceConfig;
  }
  
  public function setReplicatedVoiceConfig(GoogleCloudAiplatformV1ReplicatedVoiceConfig $replicatedVoiceConfig)
  {
    $this->replicatedVoiceConfig = $replicatedVoiceConfig;
  }
  
  public function getReplicatedVoiceConfig()
  {
    return $this->replicatedVoiceConfig;
  }
}


class_alias(GoogleCloudAiplatformV1VoiceConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1VoiceConfig');
