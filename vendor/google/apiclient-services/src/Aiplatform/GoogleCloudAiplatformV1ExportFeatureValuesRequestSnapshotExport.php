<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportFeatureValuesRequestSnapshotExport extends \Google\Model
{
  
  public $snapshotTime;
  
  public $startTime;

  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudAiplatformV1ExportFeatureValuesRequestSnapshotExport::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportFeatureValuesRequestSnapshotExport');
