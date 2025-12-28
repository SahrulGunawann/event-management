<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureStatsAnomaly extends \Google\Model
{
  
  public $anomalyDetectionThreshold;
  
  public $anomalyUri;
  
  public $distributionDeviation;
  
  public $endTime;
  
  public $score;
  
  public $startTime;
  
  public $statsUri;

  public function setAnomalyDetectionThreshold($anomalyDetectionThreshold)
  {
    $this->anomalyDetectionThreshold = $anomalyDetectionThreshold;
  }
  public function getAnomalyDetectionThreshold()
  {
    return $this->anomalyDetectionThreshold;
  }
  
  public function setAnomalyUri($anomalyUri)
  {
    $this->anomalyUri = $anomalyUri;
  }
  
  public function getAnomalyUri()
  {
    return $this->anomalyUri;
  }
  public function setDistributionDeviation($distributionDeviation)
  {
    $this->distributionDeviation = $distributionDeviation;
  }
  public function getDistributionDeviation()
  {
    return $this->distributionDeviation;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  public function setScore($score)
  {
    $this->score = $score;
  }
  public function getScore()
  {
    return $this->score;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatsUri($statsUri)
  {
    $this->statsUri = $statsUri;
  }
  
  public function getStatsUri()
  {
    return $this->statsUri;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureStatsAnomaly::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureStatsAnomaly');
