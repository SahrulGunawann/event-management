<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1HyperparameterSpec extends \Google\Collection
{
  
  public const ALGORITHM_ALGORITHM_UNSPECIFIED = 'ALGORITHM_UNSPECIFIED';
  
  public const ALGORITHM_GRID_SEARCH = 'GRID_SEARCH';
  
  public const ALGORITHM_RANDOM_SEARCH = 'RANDOM_SEARCH';
  
  public const GOAL_GOAL_TYPE_UNSPECIFIED = 'GOAL_TYPE_UNSPECIFIED';
  
  public const GOAL_MAXIMIZE = 'MAXIMIZE';
  
  public const GOAL_MINIMIZE = 'MINIMIZE';
  protected $collection_key = 'params';
  
  public $algorithm;
  
  public $enableTrialEarlyStopping;
  
  public $goal;
  
  public $hyperparameterMetricTag;
  
  public $maxFailedTrials;
  
  public $maxParallelTrials;
  
  public $maxTrials;
  protected $paramsType = GoogleCloudMlV1ParameterSpec::class;
  protected $paramsDataType = 'array';
  
  public $resumePreviousJobId;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setEnableTrialEarlyStopping($enableTrialEarlyStopping)
  {
    $this->enableTrialEarlyStopping = $enableTrialEarlyStopping;
  }
  
  public function getEnableTrialEarlyStopping()
  {
    return $this->enableTrialEarlyStopping;
  }
  
  public function setGoal($goal)
  {
    $this->goal = $goal;
  }
  
  public function getGoal()
  {
    return $this->goal;
  }
  
  public function setHyperparameterMetricTag($hyperparameterMetricTag)
  {
    $this->hyperparameterMetricTag = $hyperparameterMetricTag;
  }
  
  public function getHyperparameterMetricTag()
  {
    return $this->hyperparameterMetricTag;
  }
  
  public function setMaxFailedTrials($maxFailedTrials)
  {
    $this->maxFailedTrials = $maxFailedTrials;
  }
  
  public function getMaxFailedTrials()
  {
    return $this->maxFailedTrials;
  }
  
  public function setMaxParallelTrials($maxParallelTrials)
  {
    $this->maxParallelTrials = $maxParallelTrials;
  }
  
  public function getMaxParallelTrials()
  {
    return $this->maxParallelTrials;
  }
  
  public function setMaxTrials($maxTrials)
  {
    $this->maxTrials = $maxTrials;
  }
  
  public function getMaxTrials()
  {
    return $this->maxTrials;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setResumePreviousJobId($resumePreviousJobId)
  {
    $this->resumePreviousJobId = $resumePreviousJobId;
  }
  
  public function getResumePreviousJobId()
  {
    return $this->resumePreviousJobId;
  }
}


class_alias(GoogleCloudMlV1HyperparameterSpec::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1HyperparameterSpec');
