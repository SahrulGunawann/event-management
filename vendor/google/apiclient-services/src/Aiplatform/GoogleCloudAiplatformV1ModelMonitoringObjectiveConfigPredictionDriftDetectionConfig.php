<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigPredictionDriftDetectionConfig extends \Google\Model
{
  protected $attributionScoreDriftThresholdsType = GoogleCloudAiplatformV1ThresholdConfig::class;
  protected $attributionScoreDriftThresholdsDataType = 'map';
  protected $defaultDriftThresholdType = GoogleCloudAiplatformV1ThresholdConfig::class;
  protected $defaultDriftThresholdDataType = '';
  protected $driftThresholdsType = GoogleCloudAiplatformV1ThresholdConfig::class;
  protected $driftThresholdsDataType = 'map';

  
  public function setAttributionScoreDriftThresholds($attributionScoreDriftThresholds)
  {
    $this->attributionScoreDriftThresholds = $attributionScoreDriftThresholds;
  }
  
  public function getAttributionScoreDriftThresholds()
  {
    return $this->attributionScoreDriftThresholds;
  }
  
  public function setDefaultDriftThreshold(GoogleCloudAiplatformV1ThresholdConfig $defaultDriftThreshold)
  {
    $this->defaultDriftThreshold = $defaultDriftThreshold;
  }
  
  public function getDefaultDriftThreshold()
  {
    return $this->defaultDriftThreshold;
  }
  
  public function setDriftThresholds($driftThresholds)
  {
    $this->driftThresholds = $driftThresholds;
  }
  
  public function getDriftThresholds()
  {
    return $this->driftThresholds;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigPredictionDriftDetectionConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigPredictionDriftDetectionConfig');
