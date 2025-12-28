<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SyncFeatureViewResponse extends \Google\Model
{
  
  public $featureViewSync;

  
  public function setFeatureViewSync($featureViewSync)
  {
    $this->featureViewSync = $featureViewSync;
  }
  
  public function getFeatureViewSync()
  {
    return $this->featureViewSync;
  }
}


class_alias(GoogleCloudAiplatformV1SyncFeatureViewResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SyncFeatureViewResponse');
