<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewBigtableMetadata extends \Google\Model
{
  
  public $readAppProfile;

  
  public function setReadAppProfile($readAppProfile)
  {
    $this->readAppProfile = $readAppProfile;
  }
  
  public function getReadAppProfile()
  {
    return $this->readAppProfile;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewBigtableMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewBigtableMetadata');
