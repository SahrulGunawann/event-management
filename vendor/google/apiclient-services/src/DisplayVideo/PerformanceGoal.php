<?php


namespace Google\Service\DisplayVideo;

class PerformanceGoal extends \Google\Model
{
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_UNSPECIFIED = 'PERFORMANCE_GOAL_TYPE_UNSPECIFIED';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_CPM = 'PERFORMANCE_GOAL_TYPE_CPM';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_CPC = 'PERFORMANCE_GOAL_TYPE_CPC';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_CPA = 'PERFORMANCE_GOAL_TYPE_CPA';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_CTR = 'PERFORMANCE_GOAL_TYPE_CTR';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_VIEWABILITY = 'PERFORMANCE_GOAL_TYPE_VIEWABILITY';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_CPIAVC = 'PERFORMANCE_GOAL_TYPE_CPIAVC';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_CPE = 'PERFORMANCE_GOAL_TYPE_CPE';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_CPV = 'PERFORMANCE_GOAL_TYPE_CPV';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_CLICK_CVR = 'PERFORMANCE_GOAL_TYPE_CLICK_CVR';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_IMPRESSION_CVR = 'PERFORMANCE_GOAL_TYPE_IMPRESSION_CVR';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_VCPM = 'PERFORMANCE_GOAL_TYPE_VCPM';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_VTR = 'PERFORMANCE_GOAL_TYPE_VTR';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_AUDIO_COMPLETION_RATE = 'PERFORMANCE_GOAL_TYPE_AUDIO_COMPLETION_RATE';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_VIDEO_COMPLETION_RATE = 'PERFORMANCE_GOAL_TYPE_VIDEO_COMPLETION_RATE';
  
  public const PERFORMANCE_GOAL_TYPE_PERFORMANCE_GOAL_TYPE_OTHER = 'PERFORMANCE_GOAL_TYPE_OTHER';
  
  public $performanceGoalAmountMicros;
  
  public $performanceGoalPercentageMicros;
  
  public $performanceGoalString;
  
  public $performanceGoalType;

  
  public function setPerformanceGoalAmountMicros($performanceGoalAmountMicros)
  {
    $this->performanceGoalAmountMicros = $performanceGoalAmountMicros;
  }
  
  public function getPerformanceGoalAmountMicros()
  {
    return $this->performanceGoalAmountMicros;
  }
  
  public function setPerformanceGoalPercentageMicros($performanceGoalPercentageMicros)
  {
    $this->performanceGoalPercentageMicros = $performanceGoalPercentageMicros;
  }
  
  public function getPerformanceGoalPercentageMicros()
  {
    return $this->performanceGoalPercentageMicros;
  }
  
  public function setPerformanceGoalString($performanceGoalString)
  {
    $this->performanceGoalString = $performanceGoalString;
  }
  
  public function getPerformanceGoalString()
  {
    return $this->performanceGoalString;
  }
  
  public function setPerformanceGoalType($performanceGoalType)
  {
    $this->performanceGoalType = $performanceGoalType;
  }
  
  public function getPerformanceGoalType()
  {
    return $this->performanceGoalType;
  }
}


class_alias(PerformanceGoal::class, 'Google_Service_DisplayVideo_PerformanceGoal');
