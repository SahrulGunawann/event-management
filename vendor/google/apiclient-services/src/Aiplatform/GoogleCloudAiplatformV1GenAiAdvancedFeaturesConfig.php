<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfig extends \Google\Model
{
  protected $ragConfigType = GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfigRagConfig::class;
  protected $ragConfigDataType = '';

  
  public function setRagConfig(GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfigRagConfig $ragConfig)
  {
    $this->ragConfig = $ragConfig;
  }
  
  public function getRagConfig()
  {
    return $this->ragConfig;
  }
}


class_alias(GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfig');
