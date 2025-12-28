<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseInstanceNetwork extends \Google\Collection
{
  protected $collection_key = 'ipAddresses';
  
  public $hostNames;
  
  public $ipAddresses;
  
  public $primaryMacAddress;

  
  public function setHostNames($hostNames)
  {
    $this->hostNames = $hostNames;
  }
  
  public function getHostNames()
  {
    return $this->hostNames;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setPrimaryMacAddress($primaryMacAddress)
  {
    $this->primaryMacAddress = $primaryMacAddress;
  }
  
  public function getPrimaryMacAddress()
  {
    return $this->primaryMacAddress;
  }
}


class_alias(DatabaseInstanceNetwork::class, 'Google_Service_MigrationCenterAPI_DatabaseInstanceNetwork');
