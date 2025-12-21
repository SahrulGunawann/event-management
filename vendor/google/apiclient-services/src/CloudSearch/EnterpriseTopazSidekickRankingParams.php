<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickRankingParams extends \Google\Model
{
  
  public const PRIORITY_UNKNOWN = 'UNKNOWN';
  
  public const PRIORITY_CRITICAL = 'CRITICAL';
  
  public const PRIORITY_IMPORTANT = 'IMPORTANT';
  
  public const PRIORITY_HIGH = 'HIGH';
  
  public const PRIORITY_NORMAL = 'NORMAL';
  
  public const PRIORITY_BEST_EFFORT = 'BEST_EFFORT';
  
  public const TYPE_FIXED = 'FIXED';
  
  public const TYPE_FLEXIBLE = 'FLEXIBLE';
  
  public $endTimeMs;
  
  public $priority;
  
  public $score;
  
  public $spanMs;
  
  public $startTimeMs;
  
  public $type;

  
  public function setEndTimeMs($endTimeMs)
  {
    $this->endTimeMs = $endTimeMs;
  }
  
  public function getEndTimeMs()
  {
    return $this->endTimeMs;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setSpanMs($spanMs)
  {
    $this->spanMs = $spanMs;
  }
  
  public function getSpanMs()
  {
    return $this->spanMs;
  }
  
  public function setStartTimeMs($startTimeMs)
  {
    $this->startTimeMs = $startTimeMs;
  }
  
  public function getStartTimeMs()
  {
    return $this->startTimeMs;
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


class_alias(EnterpriseTopazSidekickRankingParams::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickRankingParams');
