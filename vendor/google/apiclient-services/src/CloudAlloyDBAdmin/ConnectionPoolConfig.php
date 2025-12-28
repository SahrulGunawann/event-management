<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ConnectionPoolConfig extends \Google\Model
{
  
  public $enabled;
  
  public $flags;
  
  public $poolerCount;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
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


class_alias(ConnectionPoolConfig::class, 'Google_Service_CloudAlloyDBAdmin_ConnectionPoolConfig');
