<?php


namespace Google\Service\VMwareEngine;

class ThirdPartyFileService extends \Google\Collection
{
  protected $collection_key = 'servers';
  
  public $fileShare;
  
  public $network;
  
  public $servers;

  
  public function setFileShare($fileShare)
  {
    $this->fileShare = $fileShare;
  }
  
  public function getFileShare()
  {
    return $this->fileShare;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setServers($servers)
  {
    $this->servers = $servers;
  }
  
  public function getServers()
  {
    return $this->servers;
  }
}


class_alias(ThirdPartyFileService::class, 'Google_Service_VMwareEngine_ThirdPartyFileService');
