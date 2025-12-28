<?php


namespace Google\Service\Monitoring;

class WindowsBasedSli extends \Google\Model
{
  
  public $goodBadMetricFilter;
  protected $goodTotalRatioThresholdType = PerformanceThreshold::class;
  protected $goodTotalRatioThresholdDataType = '';
  protected $metricMeanInRangeType = MetricRange::class;
  protected $metricMeanInRangeDataType = '';
  protected $metricSumInRangeType = MetricRange::class;
  protected $metricSumInRangeDataType = '';
  
  public $windowPeriod;

  
  public function setGoodBadMetricFilter($goodBadMetricFilter)
  {
    $this->goodBadMetricFilter = $goodBadMetricFilter;
  }
  
  public function getGoodBadMetricFilter()
  {
    return $this->goodBadMetricFilter;
  }
  
  public function setGoodTotalRatioThreshold(PerformanceThreshold $goodTotalRatioThreshold)
  {
    $this->goodTotalRatioThreshold = $goodTotalRatioThreshold;
  }
  
  public function getGoodTotalRatioThreshold()
  {
    return $this->goodTotalRatioThreshold;
  }
  
  public function setMetricMeanInRange(MetricRange $metricMeanInRange)
  {
    $this->metricMeanInRange = $metricMeanInRange;
  }
  
  public function getMetricMeanInRange()
  {
    return $this->metricMeanInRange;
  }
  
  public function setMetricSumInRange(MetricRange $metricSumInRange)
  {
    $this->metricSumInRange = $metricSumInRange;
  }
  
  public function getMetricSumInRange()
  {
    return $this->metricSumInRange;
  }
  
  public function setWindowPeriod($windowPeriod)
  {
    $this->windowPeriod = $windowPeriod;
  }
  
  public function getWindowPeriod()
  {
    return $this->windowPeriod;
  }
}


class_alias(WindowsBasedSli::class, 'Google_Service_Monitoring_WindowsBasedSli');
