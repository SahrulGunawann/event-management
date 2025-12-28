<?php


namespace Google\Service\CloudRedis;

class ClusterPersistenceConfig extends \Google\Model
{
  
  public const MODE_PERSISTENCE_MODE_UNSPECIFIED = 'PERSISTENCE_MODE_UNSPECIFIED';
  
  public const MODE_DISABLED = 'DISABLED';
  
  public const MODE_RDB = 'RDB';
  
  public const MODE_AOF = 'AOF';
  protected $aofConfigType = AOFConfig::class;
  protected $aofConfigDataType = '';
  
  public $mode;
  protected $rdbConfigType = RDBConfig::class;
  protected $rdbConfigDataType = '';

  
  public function setAofConfig(AOFConfig $aofConfig)
  {
    $this->aofConfig = $aofConfig;
  }
  
  public function getAofConfig()
  {
    return $this->aofConfig;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setRdbConfig(RDBConfig $rdbConfig)
  {
    $this->rdbConfig = $rdbConfig;
  }
  
  public function getRdbConfig()
  {
    return $this->rdbConfig;
  }
}


class_alias(ClusterPersistenceConfig::class, 'Google_Service_CloudRedis_ClusterPersistenceConfig');
