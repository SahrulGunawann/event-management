<?php


namespace Google\Service\AnalyticsData;

class CohortsRange extends \Google\Model
{
  
  public const GRANULARITY_GRANULARITY_UNSPECIFIED = 'GRANULARITY_UNSPECIFIED';
  
  public const GRANULARITY_DAILY = 'DAILY';
  
  public const GRANULARITY_WEEKLY = 'WEEKLY';
  
  public const GRANULARITY_MONTHLY = 'MONTHLY';
  
  public $endOffset;
  
  public $granularity;
  
  public $startOffset;

  
  public function setEndOffset($endOffset)
  {
    $this->endOffset = $endOffset;
  }
  
  public function getEndOffset()
  {
    return $this->endOffset;
  }
  
  public function setGranularity($granularity)
  {
    $this->granularity = $granularity;
  }
  
  public function getGranularity()
  {
    return $this->granularity;
  }
  
  public function setStartOffset($startOffset)
  {
    $this->startOffset = $startOffset;
  }
  
  public function getStartOffset()
  {
    return $this->startOffset;
  }
}


class_alias(CohortsRange::class, 'Google_Service_AnalyticsData_CohortsRange');
