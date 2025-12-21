<?php


namespace Google\Service\SQLAdmin;

class ConnectionPoolConfig extends \Google\Collection
{
  protected $collection_key = 'flags';
  
  public $connectionPoolingEnabled;
  protected $flagsType = ConnectionPoolFlags::class;
  protected $flagsDataType = 'array';
  
  public $poolerCount;

  
  public function setConnectionPoolingEnabled($connectionPoolingEnabled)
  {
    $this->connectionPoolingEnabled = $connectionPoolingEnabled;
  }
  
  public function getConnectionPoolingEnabled()
  {
    return $this->connectionPoolingEnabled;
  }
  
  public function setFlags($flags)
  {
    $this->flags = $flags;
  }
  
  public function getFlags()
  {
    return $this->flags;
  }
  
  public function setPoolerCount($poolerCount)
  {
    $this->poolerCount = $poolerCount;
  }
  
  public function getPoolerCount()
  {
    return $this->poolerCount;
  }
}


class_alias(ConnectionPoolConfig::class, 'Google_Service_SQLAdmin_ConnectionPoolConfig');
