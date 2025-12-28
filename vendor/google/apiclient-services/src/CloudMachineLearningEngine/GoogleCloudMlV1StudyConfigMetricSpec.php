<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1StudyConfigMetricSpec extends \Google\Model
{
  
  public const GOAL_GOAL_TYPE_UNSPECIFIED = 'GOAL_TYPE_UNSPECIFIED';
  
  public const GOAL_MAXIMIZE = 'MAXIMIZE';
  
  public const GOAL_MINIMIZE = 'MINIMIZE';
  
  public $goal;
  
  public $metric;

  
  public function setGoal($goal)
  {
    $this->goal = $goal;
  }
  
  public function getGoal()
  {
    return $this->goal;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
}


class_alias(GoogleCloudMlV1StudyConfigMetricSpec::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1StudyConfigMetricSpec');
