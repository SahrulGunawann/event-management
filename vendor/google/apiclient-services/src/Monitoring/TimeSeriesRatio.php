<?php


namespace Google\Service\Monitoring;

class TimeSeriesRatio extends \Google\Model
{
  
  public $badServiceFilter;
  
  public $goodServiceFilter;
  
  public $totalServiceFilter;

  
  public function setBadServiceFilter($badServiceFilter)
  {
    $this->badServiceFilter = $badServiceFilter;
  }
  
  public function getBadServiceFilter()
  {
    return $this->badServiceFilter;
  }
  
  public function setGoodServiceFilter($goodServiceFilter)
  {
    $this->goodServiceFilter = $goodServiceFilter;
  }
  
  public function getGoodServiceFilter()
  {
    return $this->goodServiceFilter;
  }
  
  public function setTotalServiceFilter($totalServiceFilter)
  {
    $this->totalServiceFilter = $totalServiceFilter;
  }
  
  public function getTotalServiceFilter()
  {
    return $this->totalServiceFilter;
  }
}


class_alias(TimeSeriesRatio::class, 'Google_Service_Monitoring_TimeSeriesRatio');
