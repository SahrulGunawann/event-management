<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureMonitoringStatsAnomaly extends \Google\Model
{
  
  public const OBJECTIVE_OBJECTIVE_UNSPECIFIED = 'OBJECTIVE_UNSPECIFIED';
  
  public const OBJECTIVE_IMPORT_FEATURE_ANALYSIS = 'IMPORT_FEATURE_ANALYSIS';
  
  public const OBJECTIVE_SNAPSHOT_ANALYSIS = 'SNAPSHOT_ANALYSIS';
  protected $featureStatsAnomalyType = GoogleCloudAiplatformV1FeatureStatsAnomaly::class;
  protected $featureStatsAnomalyDataType = '';
  
  public $objective;

  
  public function setFeatureStatsAnomaly(GoogleCloudAiplatformV1FeatureStatsAnomaly $featureStatsAnomaly)
  {
    $this->featureStatsAnomaly = $featureStatsAnomaly;
  }
  
  public function getFeatureStatsAnomaly()
  {
    return $this->featureStatsAnomaly;
  }
  
  public function setObjective($objective)
  {
    $this->objective = $objective;
  }
  
  public function getObjective()
  {
    return $this->objective;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureMonitoringStatsAnomaly::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureMonitoringStatsAnomaly');
