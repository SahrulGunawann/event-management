<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeaturestoreMonitoringConfigSnapshotAnalysis extends \Google\Model
{
  
  public $disabled;
  
  public $monitoringIntervalDays;
  
  public $stalenessDays;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setMonitoringIntervalDays($monitoringIntervalDays)
  {
    $this->monitoringIntervalDays = $monitoringIntervalDays;
  }
  
  public function getMonitoringIntervalDays()
  {
    return $this->monitoringIntervalDays;
  }
  
  public function setStalenessDays($stalenessDays)
  {
    $this->stalenessDays = $stalenessDays;
  }
  
  public function getStalenessDays()
  {
    return $this->stalenessDays;
  }
}


class_alias(GoogleCloudAiplatformV1FeaturestoreMonitoringConfigSnapshotAnalysis::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeaturestoreMonitoringConfigSnapshotAnalysis');
