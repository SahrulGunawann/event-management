<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringStatsAnomalies extends \Google\Collection
{
  
  public const OBJECTIVE_MODEL_DEPLOYMENT_MONITORING_OBJECTIVE_TYPE_UNSPECIFIED = 'MODEL_DEPLOYMENT_MONITORING_OBJECTIVE_TYPE_UNSPECIFIED';
  
  public const OBJECTIVE_RAW_FEATURE_SKEW = 'RAW_FEATURE_SKEW';
  
  public const OBJECTIVE_RAW_FEATURE_DRIFT = 'RAW_FEATURE_DRIFT';
  
  public const OBJECTIVE_FEATURE_ATTRIBUTION_SKEW = 'FEATURE_ATTRIBUTION_SKEW';
  
  public const OBJECTIVE_FEATURE_ATTRIBUTION_DRIFT = 'FEATURE_ATTRIBUTION_DRIFT';
  protected $collection_key = 'featureStats';
  
  public $anomalyCount;
  
  public $deployedModelId;
  protected $featureStatsType = GoogleCloudAiplatformV1ModelMonitoringStatsAnomaliesFeatureHistoricStatsAnomalies::class;
  protected $featureStatsDataType = 'array';
  
  public $objective;

  
  public function setAnomalyCount($anomalyCount)
  {
    $this->anomalyCount = $anomalyCount;
  }
  
  public function getAnomalyCount()
  {
    return $this->anomalyCount;
  }
  
  public function setDeployedModelId($deployedModelId)
  {
    $this->deployedModelId = $deployedModelId;
  }
  
  public function getDeployedModelId()
  {
    return $this->deployedModelId;
  }
  
  public function setFeatureStats($featureStats)
  {
    $this->featureStats = $featureStats;
  }
  
  public function getFeatureStats()
  {
    return $this->featureStats;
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


class_alias(GoogleCloudAiplatformV1ModelMonitoringStatsAnomalies::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringStatsAnomalies');
