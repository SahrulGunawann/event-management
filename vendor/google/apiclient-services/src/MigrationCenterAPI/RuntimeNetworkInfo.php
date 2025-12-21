<?php


namespace Google\Service\MigrationCenterAPI;

class RuntimeNetworkInfo extends \Google\Model
{
  protected $connectionsType = NetworkConnectionList::class;
  protected $connectionsDataType = '';
  
  public $scanTime;

  
  public function setConnections(NetworkConnectionList $connections)
  {
    $this->connections = $connections;
  }
  
  public function getConnections()
  {
    return $this->connections;
  }
  
  public function setScanTime($scanTime)
  {
    $this->scanTime = $scanTime;
  }
  
  public function getScanTime()
  {
    return $this->scanTime;
  }
}


class_alias(RuntimeNetworkInfo::class, 'Google_Service_MigrationCenterAPI_RuntimeNetworkInfo');
