<?php


namespace Google\Service\MigrationCenterAPI;

class NetworkAdapterDetails extends \Google\Model
{
  
  public $adapterType;
  protected $addressesType = NetworkAddressList::class;
  protected $addressesDataType = '';
  
  public $macAddress;

  
  public function setAdapterType($adapterType)
  {
    $this->adapterType = $adapterType;
  }
  
  public function getAdapterType()
  {
    return $this->adapterType;
  }
  
  public function setAddresses(NetworkAddressList $addresses)
  {
    $this->addresses = $addresses;
  }
  
  public function getAddresses()
  {
    return $this->addresses;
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


class_alias(NetworkAdapterDetails::class, 'Google_Service_MigrationCenterAPI_NetworkAdapterDetails');
