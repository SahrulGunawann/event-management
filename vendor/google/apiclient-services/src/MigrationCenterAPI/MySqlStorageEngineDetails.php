<?php


namespace Google\Service\MigrationCenterAPI;

class MySqlStorageEngineDetails extends \Google\Model
{
  
  public const ENGINE_ENGINE_UNSPECIFIED = 'ENGINE_UNSPECIFIED';
  
  public const ENGINE_INNODB = 'INNODB';
  
  public const ENGINE_MYISAM = 'MYISAM';
  
  public const ENGINE_MEMORY = 'MEMORY';
  
  public const ENGINE_CSV = 'CSV';
  
  public const ENGINE_ARCHIVE = 'ARCHIVE';
  
  public const ENGINE_BLACKHOLE = 'BLACKHOLE';
  
  public const ENGINE_NDB = 'NDB';
  
  public const ENGINE_MERGE = 'MERGE';
  
  public const ENGINE_FEDERATED = 'FEDERATED';
  
  public const ENGINE_EXAMPLE = 'EXAMPLE';
  
  public const ENGINE_OTHER = 'OTHER';
  
  public $encryptedTableCount;
  
  public $engine;
  
  public $tableCount;

  
  public function setEncryptedTableCount($encryptedTableCount)
  {
    $this->encryptedTableCount = $encryptedTableCount;
  }
  
  public function getEncryptedTableCount()
  {
    return $this->encryptedTableCount;
  }
  
  public function setEngine($engine)
  {
    $this->engine = $engine;
  }
  
  public function getEngine()
  {
    return $this->engine;
  }
  
  public function setTableCount($tableCount)
  {
    $this->tableCount = $tableCount;
  }
  
  public function getTableCount()
  {
    return $this->tableCount;
  }
}


class_alias(MySqlStorageEngineDetails::class, 'Google_Service_MigrationCenterAPI_MySqlStorageEngineDetails');
