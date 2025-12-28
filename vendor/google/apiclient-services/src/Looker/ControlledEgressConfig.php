<?php


namespace Google\Service\Looker;

class ControlledEgressConfig extends \Google\Collection
{
  protected $collection_key = 'webProxyIps';
  
  public $egressFqdns;
  
  public $marketplaceEnabled;
  
  public $webProxyIps;

  
  public function setEgressFqdns($egressFqdns)
  {
    $this->egressFqdns = $egressFqdns;
  }
  
  public function getEgressFqdns()
  {
    return $this->egressFqdns;
  }
  
  public function setMarketplaceEnabled($marketplaceEnabled)
  {
    $this->marketplaceEnabled = $marketplaceEnabled;
  }
  
  public function getMarketplaceEnabled()
  {
    return $this->marketplaceEnabled;
  }
  
  public function setWebProxyIps($webProxyIps)
  {
    $this->webProxyIps = $webProxyIps;
  }
  
  public function getWebProxyIps()
  {
    return $this->webProxyIps;
  }
}


class_alias(ControlledEgressConfig::class, 'Google_Service_Looker_ControlledEgressConfig');
