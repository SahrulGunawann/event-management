<?php


namespace Google\Service\Compute;

class InterconnectDiagnostics extends \Google\Collection
{
  
  public const BUNDLE_AGGREGATION_TYPE_BUNDLE_AGGREGATION_TYPE_LACP = 'BUNDLE_AGGREGATION_TYPE_LACP';
  
  public const BUNDLE_AGGREGATION_TYPE_BUNDLE_AGGREGATION_TYPE_STATIC = 'BUNDLE_AGGREGATION_TYPE_STATIC';
  
  public const BUNDLE_OPERATIONAL_STATUS_BUNDLE_OPERATIONAL_STATUS_DOWN = 'BUNDLE_OPERATIONAL_STATUS_DOWN';
  
  public const BUNDLE_OPERATIONAL_STATUS_BUNDLE_OPERATIONAL_STATUS_UP = 'BUNDLE_OPERATIONAL_STATUS_UP';
  protected $collection_key = 'links';
  protected $arpCachesType = InterconnectDiagnosticsARPEntry::class;
  protected $arpCachesDataType = 'array';
  
  public $bundleAggregationType;
  
  public $bundleOperationalStatus;
  protected $linksType = InterconnectDiagnosticsLinkStatus::class;
  protected $linksDataType = 'array';
  
  public $macAddress;

  
  public function setArpCaches($arpCaches)
  {
    $this->arpCaches = $arpCaches;
  }
  
  public function getArpCaches()
  {
    return $this->arpCaches;
  }
  
  public function setBundleAggregationType($bundleAggregationType)
  {
    $this->bundleAggregationType = $bundleAggregationType;
  }
  
  public function getBundleAggregationType()
  {
    return $this->bundleAggregationType;
  }
  
  public function setBundleOperationalStatus($bundleOperationalStatus)
  {
    $this->bundleOperationalStatus = $bundleOperationalStatus;
  }
  
  public function getBundleOperationalStatus()
  {
    return $this->bundleOperationalStatus;
  }
  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
  }
  
  public function setMacAddress($macAddress)
  {
    $this->macAddress = $macAddress;
  }
  
  public function getMacAddress()
  {
    return $this->macAddress;
  }
}


class_alias(InterconnectDiagnostics::class, 'Google_Service_Compute_InterconnectDiagnostics');
