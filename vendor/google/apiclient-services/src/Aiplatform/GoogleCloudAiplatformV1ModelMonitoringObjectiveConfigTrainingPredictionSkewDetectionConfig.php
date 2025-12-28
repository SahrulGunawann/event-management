<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingPredictionSkewDetectionConfig extends \Google\Model
{
  protected $attributionScoreSkewThresholdsType = GoogleCloudAiplatformV1ThresholdConfig::class;
  protected $attributionScoreSkewThresholdsDataType = 'map';
  protected $defaultSkewThresholdType = GoogleCloudAiplatformV1ThresholdConfig::class;
  protected $defaultSkewThresholdDataType = '';
  protected $skewThresholdsType = GoogleCloudAiplatformV1ThresholdConfig::class;
  protected $skewThresholdsDataType = 'map';

  
  public function setAttributionScoreSkewThresholds($attributionScoreSkewThresholds)
  {
    $this->attributionScoreSkewThresholds = $attributionScoreSkewThresholds;
  }
  
  public function getAttributionScoreSkewThresholds()
  {
    return $this->attributionScoreSkewThresholds;
  }
  
  public function setDefaultSkewThreshold(GoogleCloudAiplatformV1ThresholdConfig $defaultSkewThreshold)
  {
    $this->defaultSkewThreshold = $defaultSkewThreshold;
  }
  
  public function getDefaultSkewThreshold()
  {
    return $this->defaultSkewThreshold;
  }
  
  public function setSkewThresholds($skewThresholds)
  {
    $this->skewThresholds = $skewThresholds;
  }
  
  public function getSkewThresholds()
  {
    return $this->skewThresholds;
  }
}


class_alias(GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingPredictionSkewDetectionConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelMonitoringObjectiveConfigTrainingPredictionSkewDetectionConfig');
