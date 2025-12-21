<?php


namespace Google\Service\Monitoring;

class PerformanceThreshold extends \Google\Model
{
  protected $basicSliPerformanceType = BasicSli::class;
  protected $basicSliPerformanceDataType = '';
  protected $performanceType = RequestBasedSli::class;
  protected $performanceDataType = '';
  
  public $threshold;

  
  public function setBasicSliPerformance(BasicSli $basicSliPerformance)
  {
    $this->basicSliPerformance = $basicSliPerformance;
  }
  
  public function getBasicSliPerformance()
  {
    return $this->basicSliPerformance;
  }
  
  public function setPerformance(RequestBasedSli $performance)
  {
    $this->performance = $performance;
  }
  
  public function getPerformance()
  {
    return $this->performance;
  }
  public function setThreshold($threshold)
  {
    $this->threshold = $threshold;
  }
  public function getThreshold()
  {
    return $this->threshold;
  }
}


class_alias(PerformanceThreshold::class, 'Google_Service_Monitoring_PerformanceThreshold');
