<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchModelDeploymentMonitoringStatsAnomaliesResponse extends \Google\Collection
{
  protected $collection_key = 'monitoringStats';
  protected $monitoringStatsType = GoogleCloudAiplatformV1ModelMonitoringStatsAnomalies::class;
  protected $monitoringStatsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMonitoringStats($monitoringStats)
  {
    $this->monitoringStats = $monitoringStats;
  }
  
  public function getMonitoringStats()
  {
    return $this->monitoringStats;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudAiplatformV1SearchModelDeploymentMonitoringStatsAnomaliesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchModelDeploymentMonitoringStatsAnomaliesResponse');
