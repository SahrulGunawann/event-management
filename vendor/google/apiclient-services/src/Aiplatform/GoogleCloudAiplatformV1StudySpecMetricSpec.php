<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StudySpecMetricSpec extends \Google\Model
{
  
  public const GOAL_GOAL_TYPE_UNSPECIFIED = 'GOAL_TYPE_UNSPECIFIED';
  
  public const GOAL_MAXIMIZE = 'MAXIMIZE';
  
  public const GOAL_MINIMIZE = 'MINIMIZE';
  
  public $goal;
  
  public $metricId;
  protected $safetyConfigType = GoogleCloudAiplatformV1StudySpecMetricSpecSafetyMetricConfig::class;
  protected $safetyConfigDataType = '';

  
  public function setGoal($goal)
  {
    $this->goal = $goal;
  }
  
  public function getGoal()
  {
    return $this->goal;
  }
  
  public function setMetricId($metricId)
  {
    $this->metricId = $metricId;
  }
  
  public function getMetricId()
  {
    return $this->metricId;
  }
  
  public function setSafetyConfig(GoogleCloudAiplatformV1StudySpecMetricSpecSafetyMetricConfig $safetyConfig)
  {
    $this->safetyConfig = $safetyConfig;
  }
  
  public function getSafetyConfig()
  {
    return $this->safetyConfig;
  }
}


class_alias(GoogleCloudAiplatformV1StudySpecMetricSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StudySpecMetricSpec');
