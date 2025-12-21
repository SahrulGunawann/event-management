<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfigRagConfig extends \Google\Model
{
  
  public $enableRag;

  
  public function setEnableRag($enableRag)
  {
    $this->enableRag = $enableRag;
  }
  
  public function getEnableRag()
  {
    return $this->enableRag;
  }
}


class_alias(GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfigRagConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenAiAdvancedFeaturesConfigRagConfig');
