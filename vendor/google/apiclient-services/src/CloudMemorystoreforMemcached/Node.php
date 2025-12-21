<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class Node extends \Google\Model
{
  
  public const MEMCACHE_VERSION_MEMCACHE_VERSION_UNSPECIFIED = 'MEMCACHE_VERSION_UNSPECIFIED';
  
  public const MEMCACHE_VERSION_MEMCACHE_1_5 = 'MEMCACHE_1_5';
  
  public const MEMCACHE_VERSION_MEMCACHE_1_6_15 = 'MEMCACHE_1_6_15';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public $host;
  
  public $memcacheFullVersion;
  
  public $memcacheVersion;
  
  public $nodeId;
  protected $parametersType = MemcacheParameters::class;
  protected $parametersDataType = '';
  
  public $port;
  
  public $state;
  
  public $zone;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setMemcacheFullVersion($memcacheFullVersion)
  {
    $this->memcacheFullVersion = $memcacheFullVersion;
  }
  
  public function getMemcacheFullVersion()
  {
    return $this->memcacheFullVersion;
  }
  
  public function setMemcacheVersion($memcacheVersion)
  {
    $this->memcacheVersion = $memcacheVersion;
  }
  
  public function getMemcacheVersion()
  {
    return $this->memcacheVersion;
  }
  
  public function setNodeId($nodeId)
  {
    $this->nodeId = $nodeId;
  }
  
  public function getNodeId()
  {
    return $this->nodeId;
  }
  
  public function setParameters(MemcacheParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(Node::class, 'Google_Service_CloudMemorystoreforMemcached_Node');
