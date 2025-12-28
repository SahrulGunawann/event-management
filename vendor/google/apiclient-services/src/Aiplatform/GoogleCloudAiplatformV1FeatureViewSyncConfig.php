<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewSyncConfig extends \Google\Model
{
  
  public $continuous;
  
  public $cron;

  
  public function setContinuous($continuous)
  {
    $this->continuous = $continuous;
  }
  
  public function getContinuous()
  {
    return $this->continuous;
  }
  
  public function setCron($cron)
  {
    $this->cron = $cron;
  }
  
  public function getCron()
  {
    return $this->cron;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewSyncConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewSyncConfig');
