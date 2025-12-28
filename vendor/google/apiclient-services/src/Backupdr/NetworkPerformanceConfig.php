<?php


namespace Google\Service\Backupdr;

class NetworkPerformanceConfig extends \Google\Model
{
  
  public const TOTAL_EGRESS_BANDWIDTH_TIER_TIER_UNSPECIFIED = 'TIER_UNSPECIFIED';
  
  public const TOTAL_EGRESS_BANDWIDTH_TIER_DEFAULT = 'DEFAULT';
  
  public const TOTAL_EGRESS_BANDWIDTH_TIER_TIER_1 = 'TIER_1';
  
  public $totalEgressBandwidthTier;

  
  public function setTotalEgressBandwidthTier($totalEgressBandwidthTier)
  {
    $this->totalEgressBandwidthTier = $totalEgressBandwidthTier;
  }
  
  public function getTotalEgressBandwidthTier()
  {
    return $this->totalEgressBandwidthTier;
  }
}


class_alias(NetworkPerformanceConfig::class, 'Google_Service_Backupdr_NetworkPerformanceConfig');
