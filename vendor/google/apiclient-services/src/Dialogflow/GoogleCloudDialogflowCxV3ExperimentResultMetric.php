<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExperimentResultMetric extends \Google\Model
{
  
  public const COUNT_TYPE_COUNT_TYPE_UNSPECIFIED = 'COUNT_TYPE_UNSPECIFIED';
  
  public const COUNT_TYPE_TOTAL_NO_MATCH_COUNT = 'TOTAL_NO_MATCH_COUNT';
  
  public const COUNT_TYPE_TOTAL_TURN_COUNT = 'TOTAL_TURN_COUNT';
  
  public const COUNT_TYPE_AVERAGE_TURN_COUNT = 'AVERAGE_TURN_COUNT';
  
  public const TYPE_METRIC_UNSPECIFIED = 'METRIC_UNSPECIFIED';
  
  public const TYPE_CONTAINED_SESSION_NO_CALLBACK_RATE = 'CONTAINED_SESSION_NO_CALLBACK_RATE';
  
  public const TYPE_LIVE_AGENT_HANDOFF_RATE = 'LIVE_AGENT_HANDOFF_RATE';
  
  public const TYPE_CALLBACK_SESSION_RATE = 'CALLBACK_SESSION_RATE';
  
  public const TYPE_ABANDONED_SESSION_RATE = 'ABANDONED_SESSION_RATE';
  
  public const TYPE_SESSION_END_RATE = 'SESSION_END_RATE';
  protected $confidenceIntervalType = GoogleCloudDialogflowCxV3ExperimentResultConfidenceInterval::class;
  protected $confidenceIntervalDataType = '';
  
  public $count;
  
  public $countType;
  
  public $ratio;
  
  public $type;

  
  public function setConfidenceInterval(GoogleCloudDialogflowCxV3ExperimentResultConfidenceInterval $confidenceInterval)
  {
    $this->confidenceInterval = $confidenceInterval;
  }
  
  public function getConfidenceInterval()
  {
    return $this->confidenceInterval;
  }
  public function setCount($count)
  {
    $this->count = $count;
  }
  public function getCount()
  {
    return $this->count;
  }
  
  public function setCountType($countType)
  {
    $this->countType = $countType;
  }
  
  public function getCountType()
  {
    return $this->countType;
  }
  public function setRatio($ratio)
  {
    $this->ratio = $ratio;
  }
  public function getRatio()
  {
    return $this->ratio;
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


class_alias(GoogleCloudDialogflowCxV3ExperimentResultMetric::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExperimentResultMetric');
