<?php


namespace Google\Service\MigrationCenterAPI;

class DailyResourceUsageAggregationNetwork extends \Google\Model
{
  protected $egressBpsType = DailyResourceUsageAggregationStats::class;
  protected $egressBpsDataType = '';
  protected $ingressBpsType = DailyResourceUsageAggregationStats::class;
  protected $ingressBpsDataType = '';

  
  public function setEgressBps(DailyResourceUsageAggregationStats $egressBps)
  {
    $this->egressBps = $egressBps;
  }
  
  public function getEgressBps()
  {
    return $this->egressBps;
  }
  
  public function setIngressBps(DailyResourceUsageAggregationStats $ingressBps)
  {
    $this->ingressBps = $ingressBps;
  }
  
  public function getIngressBps()
  {
    return $this->ingressBps;
  }
}


class_alias(DailyResourceUsageAggregationNetwork::class, 'Google_Service_MigrationCenterAPI_DailyResourceUsageAggregationNetwork');
