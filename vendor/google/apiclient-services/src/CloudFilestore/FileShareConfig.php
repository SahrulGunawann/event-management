<?php


namespace Google\Service\CloudFilestore;

class FileShareConfig extends \Google\Collection
{
  protected $collection_key = 'nfsExportOptions';
  
  public $capacityGb;
  
  public $name;
  protected $nfsExportOptionsType = NfsExportOptions::class;
  protected $nfsExportOptionsDataType = 'array';
  
  public $sourceBackup;
  
  public $sourceBackupdrBackup;

  
  public function setCapacityGb($capacityGb)
  {
    $this->capacityGb = $capacityGb;
  }
  
  public function getCapacityGb()
  {
    return $this->capacityGb;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNfsExportOptions($nfsExportOptions)
  {
    $this->nfsExportOptions = $nfsExportOptions;
  }
  
  public function getNfsExportOptions()
  {
    return $this->nfsExportOptions;
  }
  
  public function setSourceBackup($sourceBackup)
  {
    $this->sourceBackup = $sourceBackup;
  }
  
  public function getSourceBackup()
  {
    return $this->sourceBackup;
  }
  
  public function setSourceBackupdrBackup($sourceBackupdrBackup)
  {
    $this->sourceBackupdrBackup = $sourceBackupdrBackup;
  }
  
  public function getSourceBackupdrBackup()
  {
    return $this->sourceBackupdrBackup;
  }
}


class_alias(FileShareConfig::class, 'Google_Service_CloudFilestore_FileShareConfig');
