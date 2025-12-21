<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeaturestoreMonitoringConfigImportFeaturesAnalysis extends \Google\Model
{
  
  public const ANOMALY_DETECTION_BASELINE_BASELINE_UNSPECIFIED = 'BASELINE_UNSPECIFIED';
  
  public const ANOMALY_DETECTION_BASELINE_LATEST_STATS = 'LATEST_STATS';
  
  public const ANOMALY_DETECTION_BASELINE_MOST_RECENT_SNAPSHOT_STATS = 'MOST_RECENT_SNAPSHOT_STATS';
  
  public const ANOMALY_DETECTION_BASELINE_PREVIOUS_IMPORT_FEATURES_STATS = 'PREVIOUS_IMPORT_FEATURES_STATS';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DEFAULT = 'DEFAULT';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public $anomalyDetectionBaseline;
  
  public $state;

  
  public function setAnomalyDetectionBaseline($anomalyDetectionBaseline)
  {
    $this->anomalyDetectionBaseline = $anomalyDetectionBaseline;
  }
  
  public function getAnomalyDetectionBaseline()
  {
    return $this->anomalyDetectionBaseline;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudAiplatformV1FeaturestoreMonitoringConfigImportFeaturesAnalysis::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeaturestoreMonitoringConfigImportFeaturesAnalysis');
