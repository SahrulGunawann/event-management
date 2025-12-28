<?php


namespace Google\Service\MigrationCenterAPI;

class VirtualMachineNetworkDetails extends \Google\Model
{
  
  public $defaultGw;
  protected $networkAdaptersType = NetworkAdapterList::class;
  protected $networkAdaptersDataType = '';
  
  public $primaryIpAddress;
  
  public $primaryMacAddress;
  
  public $publicIpAddress;

  
  public function setDefaultGw($defaultGw)
  {
    $this->defaultGw = $defaultGw;
  }
  
  public function getDefaultGw()
  {
    return $this->defaultGw;
  }
  
  public function setNetworkAdapters(NetworkAdapterList $networkAdapters)
  {
    $this->networkAdapters = $networkAdapters;
  }
  
  public function getNetworkAdapters()
  {
    return $this->networkAdapters;
  }
  
  public function setPrimaryIpAddress($primaryIpAddress)
  {
    $this->primaryIpAddress = $primaryIpAddress;
  }
  
  public function getPrimaryIpAddress()
  {
    return $this->primaryIpAddress;
  }
  
  public function setPrimaryMacAddress($primaryMacAddress)
  {
    $this->primaryMacAddress = $primaryMacAddress;
  }
  
  public function getPrimaryMacAddress()
  {
    return $this->primaryMacAddress;
  }
  
  public function setPublicIpAddress($publicIpAddress)
  {
    $this->publicIpAddress = $publicIpAddress;
  }
  
  public function getPublicIpAddress()
  {
    return $this->publicIpAddress;
  }
}


class_alias(VirtualMachineNetworkDetails::class, 'Google_Service_MigrationCenterAPI_VirtualMachineNetworkDetails');
