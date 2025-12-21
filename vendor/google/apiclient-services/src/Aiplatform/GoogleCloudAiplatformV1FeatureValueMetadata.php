<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureValueMetadata extends \Google\Model
{
  
  public $generateTime;

  
  public function setGenerateTime($generateTime)
  {
    $this->generateTime = $generateTime;
  }
  
  public function getGenerateTime()
  {
    return $this->generateTime;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureValueMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureValueMetadata');
