<?php


namespace Google\Service\Monitoring;

class DistributionCut extends \Google\Model
{
  
  public $distributionFilter;
  protected $rangeType = GoogleMonitoringV3Range::class;
  protected $rangeDataType = '';

  
  public function setDistributionFilter($distributionFilter)
  {
    $this->distributionFilter = $distributionFilter;
  }
  
  public function getDistributionFilter()
  {
    return $this->distributionFilter;
  }
  
  public function setRange(GoogleMonitoringV3Range $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DistributionCut::class, 'Google_Service_Monitoring_DistributionCut');
