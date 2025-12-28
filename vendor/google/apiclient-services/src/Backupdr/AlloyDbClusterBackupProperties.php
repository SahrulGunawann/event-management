<?php


namespace Google\Service\Backupdr;

class AlloyDbClusterBackupProperties extends \Google\Model
{
  
  public $chainId;
  
  public $databaseVersion;
  
  public $description;
  
  public $storedBytes;

  
  public function setChainId($chainId)
  {
    $this->chainId = $chainId;
  }
  
  public function getChainId()
  {
    return $this->chainId;
  }
  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setStoredBytes($storedBytes)
  {
    $this->storedBytes = $storedBytes;
  }
  
  public function getStoredBytes()
  {
    return $this->storedBytes;
  }
}


class_alias(AlloyDbClusterBackupProperties::class, 'Google_Service_Backupdr_AlloyDbClusterBackupProperties');
