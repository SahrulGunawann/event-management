<?php


namespace Google\Service\Dns;

class ManagedZonePrivateVisibilityConfig extends \Google\Collection
{
  protected $collection_key = 'networks';
  protected $gkeClustersType = ManagedZonePrivateVisibilityConfigGKECluster::class;
  protected $gkeClustersDataType = 'array';
  
  public $kind;
  protected $networksType = ManagedZonePrivateVisibilityConfigNetwork::class;
  protected $networksDataType = 'array';

  
  public function setGkeClusters($gkeClusters)
  {
    $this->gkeClusters = $gkeClusters;
  }
  
  public function getGkeClusters()
  {
    return $this->gkeClusters;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
}


class_alias(ManagedZonePrivateVisibilityConfig::class, 'Google_Service_Dns_ManagedZonePrivateVisibilityConfig');
