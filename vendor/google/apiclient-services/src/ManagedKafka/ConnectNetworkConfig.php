<?php


namespace Google\Service\ManagedKafka;

class ConnectNetworkConfig extends \Google\Collection
{
  protected $collection_key = 'dnsDomainNames';
  
  public $additionalSubnets;
  
  public $dnsDomainNames;
  
  public $primarySubnet;

  
  public function setAdditionalSubnets($additionalSubnets)
  {
    $this->additionalSubnets = $additionalSubnets;
  }
  
  public function getAdditionalSubnets()
  {
    return $this->additionalSubnets;
  }
  
  public function setDnsDomainNames($dnsDomainNames)
  {
    $this->dnsDomainNames = $dnsDomainNames;
  }
  
  public function getDnsDomainNames()
  {
    return $this->dnsDomainNames;
  }
  
  public function setPrimarySubnet($primarySubnet)
  {
    $this->primarySubnet = $primarySubnet;
  }
  
  public function getPrimarySubnet()
  {
    return $this->primarySubnet;
  }
}


class_alias(ConnectNetworkConfig::class, 'Google_Service_ManagedKafka_ConnectNetworkConfig');
