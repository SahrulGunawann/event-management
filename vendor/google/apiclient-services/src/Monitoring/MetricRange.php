<?php


namespace Google\Service\Monitoring;

class MetricRange extends \Google\Model
{
  protected $rangeType = GoogleMonitoringV3Range::class;
  protected $rangeDataType = '';
  
  public $timeSeries;

  
  public function setRange(GoogleMonitoringV3Range $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
  
  public function setTimeSeries($timeSeries)
  {
    $this->timeSeries = $timeSeries;
  }
  
  public function getTimeSeries()
  {
    return $this->timeSeries;
  }
}


class_alias(MetricRange::class, 'Google_Service_Monitoring_MetricRange');
