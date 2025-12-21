<?php


namespace Google\Service\MigrationCenterAPI;

class HostsEntry extends \Google\Collection
{
  protected $collection_key = 'hostNames';
  
  public $hostNames;
  
  public $ip;

  
  public function setHostNames($hostNames)
  {
    $this->hostNames = $hostNames;
  }
  
  public function getHostNames()
  {
    return $this->hostNames;
  }
  
  public function setIp($ip)
  {
    $this->ip = $ip;
  }
  
  public function getIp()
  {
    return $this->ip;
  }
}


class_alias(HostsEntry::class, 'Google_Service_MigrationCenterAPI_HostsEntry');
