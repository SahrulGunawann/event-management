<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringObjectiveConfig extends \Google\Model
{
  protected $explanationConfigType = GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfig::class;
  protected $explanationConfigDataType = '';
  protected $predictionDriftDetectionConfigType = GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigPredictionDriftDetectionConfig::class;
  protected $predictionDriftDetectionConfigDataType = '';
  protected $trainingDatasetType = GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingDataset::class;
  protected $trainingDatasetDataType = '';
  protected $trainingPredictionSkewDetectionConfigType = GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingPredictionSkewDetectionConfig::class;
  protected $trainingPredictionSkewDetectionConfigDataType = '';

  
  public function setExplanationConfig(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigExplanationConfig $explanationConfig)
  {
    $this->explanationConfig = $explanationConfig;
  }
  
  public function getExplanationConfig()
  {
    return $this->explanationConfig;
  }
  
  public function setPredictionDriftDetectionConfig(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigPredictionDriftDetectionConfig $predictionDriftDetectionConfig)
  {
    $this->predictionDriftDetectionConfig = $predictionDriftDetectionConfig;
  }
  
  public function getPredictionDriftDetectionConfig()
  {
    return $this->predictionDriftDetectionConfig;
  }
  
  public function setTrainingDataset(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingDataset $trainingDataset)
  {
    $this->trainingDataset = $trainingDataset;
  }
  
  public function getTrainingDataset()
  {
    return $this->trainingDataset;
  }
  
  public function setTrainingPredictionSkewDetectionConfig(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingPredictionSkewDetectionConfig $trainingPredictionSkewDetectionConfig)
  {
    $this->trainingPredictionSkewDetectionConfig = $trainingPredictionSkewDetectionConfig;
  }
  
  public function getTrainingPredictionSkewDetectionConfig()
  {
    return $this->trainingPredictionSkewDetectionConfig;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringObjectiveConfig');
