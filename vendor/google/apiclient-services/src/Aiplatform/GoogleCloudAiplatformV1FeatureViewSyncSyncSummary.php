<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewSyncSyncSummary extends \Google\Model
{
  
  public $rowSynced;
  
  public $systemWatermarkTime;
  
  public $totalSlot;

  
  public function setRowSynced($rowSynced)
  {
    $this->rowSynced = $rowSynced;
  }
  
  public function getRowSynced()
  {
    return $this->rowSynced;
  }
  
  public function setSystemWatermarkTime($systemWatermarkTime)
  {
    $this->systemWatermarkTime = $systemWatermarkTime;
  }
  
  public function getSystemWatermarkTime()
  {
    return $this->systemWatermarkTime;
  }
  
  public function setTotalSlot($totalSlot)
  {
    $this->totalSlot = $totalSlot;
  }
  
  public function getTotalSlot()
  {
    return $this->totalSlot;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewSyncSyncSummary::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewSyncSyncSummary');
