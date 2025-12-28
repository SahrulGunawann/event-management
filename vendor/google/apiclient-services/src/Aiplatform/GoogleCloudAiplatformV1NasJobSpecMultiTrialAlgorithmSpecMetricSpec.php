<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecMetricSpec extends \Google\Model
{
  
  public const GOAL_GOAL_TYPE_UNSPECIFIED = 'GOAL_TYPE_UNSPECIFIED';
  
  public const GOAL_MAXIMIZE = 'MAXIMIZE';
  
  public const GOAL_MINIMIZE = 'MINIMIZE';
  
  public $goal;
  
  public $metricId;

  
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
}


class_alias(GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecMetricSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasJobSpecMultiTrialAlgorithmSpecMetricSpec');
