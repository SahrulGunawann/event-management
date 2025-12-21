<?php


namespace Google\Service\Blogger;

class PageviewsCounts extends \Google\Model
{
  public const TIME_RANGE_ALL_TIME = 'ALL_TIME';
  public const TIME_RANGE_THIRTY_DAYS = 'THIRTY_DAYS';
  public const TIME_RANGE_SEVEN_DAYS = 'SEVEN_DAYS';
  
  public $count;
  
  public $timeRange;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setTimeRange($timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
  }
}


class_alias(PageviewsCounts::class, 'Google_Service_Blogger_PageviewsCounts');
