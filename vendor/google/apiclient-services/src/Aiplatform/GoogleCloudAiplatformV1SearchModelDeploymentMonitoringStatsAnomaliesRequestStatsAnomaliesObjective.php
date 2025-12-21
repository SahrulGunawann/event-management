<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchModelDeploymentMonitoringStatsAnomaliesRequestStatsAnomaliesObjective extends \Google\Model
{
  
  public const TYPE_MODEL_DEPLOYMENT_MONITORING_OBJECTIVE_TYPE_UNSPECIFIED = 'MODEL_DEPLOYMENT_MONITORING_OBJECTIVE_TYPE_UNSPECIFIED';
  
  public const TYPE_RAW_FEATURE_SKEW = 'RAW_FEATURE_SKEW';
  
  public const TYPE_RAW_FEATURE_DRIFT = 'RAW_FEATURE_DRIFT';
  
  public const TYPE_FEATURE_ATTRIBUTION_SKEW = 'FEATURE_ATTRIBUTION_SKEW';
  
  public const TYPE_FEATURE_ATTRIBUTION_DRIFT = 'FEATURE_ATTRIBUTION_DRIFT';
  
  public $topFeatureCount;
  
  public $type;

  
  public function setTopFeatureCount($topFeatureCount)
  {
    $this->topFeatureCount = $topFeatureCount;
  }
  
  public function getTopFeatureCount()
  {
    return $this->topFeatureCount;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudAiplatformV1SearchModelDeploymentMonitoringStatsAnomaliesRequestStatsAnomaliesObjective::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchModelDeploymentMonitoringStatsAnomaliesRequestStatsAnomaliesObjective');
