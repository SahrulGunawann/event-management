<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FasterDeploymentConfig extends \Google\Model
{
  
  public $fastTryoutEnabled;

  
  public function setFastTryoutEnabled($fastTryoutEnabled)
  {
    $this->fastTryoutEnabled = $fastTryoutEnabled;
  }
  
  public function getFastTryoutEnabled()
  {
    return $this->fastTryoutEnabled;
  }
}


class_alias(GoogleCloudAiplatformV1FasterDeploymentConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FasterDeploymentConfig');
