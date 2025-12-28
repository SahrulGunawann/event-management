<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringStatsAnomaliesFeatureHistoricStatsAnomalies extends \Google\Collection
{
  protected $collection_key = 'predictionStats';
  
  public $featureDisplayName;
  protected $predictionStatsType = GoogleCloudAiplatformV1FeatureStatsAnomaly::class;
  protected $predictionStatsDataType = 'array';
  protected $thresholdType = GoogleCloudAiplatformV1ThresholdConfig::class;
  protected $thresholdDataType = '';
  protected $trainingStatsType = GoogleCloudAiplatformV1FeatureStatsAnomaly::class;
  protected $trainingStatsDataType = '';

  
  public function setFeatureDisplayName($featureDisplayName)
  {
    $this->featureDisplayName = $featureDisplayName;
  }
  
  public function getFeatureDisplayName()
  {
    return $this->featureDisplayName;
  }
  
  public function setPredictionStats($predictionStats)
  {
    $this->predictionStats = $predictionStats;
  }
  
  public function getPredictionStats()
  {
    return $this->predictionStats;
  }
  
  public function setThreshold(GoogleCloudAiplatformV1ThresholdConfig $threshold)
  {
    $this->threshold = $threshold;
  }
  
  public function getThreshold()
  {
    return $this->threshold;
  }
  
  public function setTrainingStats(GoogleCloudAiplatformV1FeatureStatsAnomaly $trainingStats)
  {
    $this->trainingStats = $trainingStats;
  }
  
  public function getTrainingStats()
  {
    return $this->trainingStats;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringStatsAnomaliesFeatureHistoricStatsAnomalies::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringStatsAnomaliesFeatureHistoricStatsAnomalies');
