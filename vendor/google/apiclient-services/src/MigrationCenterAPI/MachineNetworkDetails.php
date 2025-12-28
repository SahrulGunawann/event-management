<?php


namespace Google\Service\MigrationCenterAPI;

class MachineNetworkDetails extends \Google\Model
{
  protected $adaptersType = NetworkAdapterList::class;
  protected $adaptersDataType = '';
  
  public $defaultGateway;
  
  public $primaryIpAddress;
  
  public $primaryMacAddress;
  
  public $publicIpAddress;

  
  public function setAdapters(NetworkAdapterList $adapters)
  {
    $this->adapters = $adapters;
  }
  
  public function getAdapters()
  {
    return $this->adapters;
  }
  
  public function setDefaultGateway($defaultGateway)
  {
    $this->defaultGateway = $defaultGateway;
  }
  
  public function getDefaultGateway()
  {
    return $this->defaultGateway;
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


class_alias(MachineNetworkDetails::class, 'Google_Service_MigrationCenterAPI_MachineNetworkDetails');
