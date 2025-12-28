<?php


namespace Google\Service\Container;

class RegistryHostConfig extends \Google\Collection
{
  protected $collection_key = 'hosts';
  protected $hostsType = HostConfig::class;
  protected $hostsDataType = 'array';
  
  public $server;

  
  public function setHosts($hosts)
  {
    $this->hosts = $hosts;
  }
  
  public function getHosts()
  {
    return $this->hosts;
  }
  
  public function setServer($server)
  {
    $this->server = $server;
  }
  
  public function getServer()
  {
    return $this->server;
  }
}


class_alias(RegistryHostConfig::class, 'Google_Service_Container_RegistryHostConfig');
