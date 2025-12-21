<?php


namespace Google\Service\AndroidManagement;

class DnsEvent extends \Google\Collection
{
  protected $collection_key = 'ipAddresses';
  
  public $hostname;
  
  public $ipAddresses;
  
  public $packageName;
  
  public $totalIpAddressesReturned;

  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setTotalIpAddressesReturned($totalIpAddressesReturned)
  {
    $this->totalIpAddressesReturned = $totalIpAddressesReturned;
  }
  
  public function getTotalIpAddressesReturned()
  {
    return $this->totalIpAddressesReturned;
  }
}


class_alias(DnsEvent::class, 'Google_Service_AndroidManagement_DnsEvent');
