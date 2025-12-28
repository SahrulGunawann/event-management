<?php


namespace Google\Service\WorkloadManager;

class BackendServer extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $backupFile;
  
  public $backupSchedule;
  
  public $name;
  
  public $osVersion;
  protected $resourcesType = CloudResource::class;
  protected $resourcesDataType = 'array';

  
  public function setBackupFile($backupFile)
  {
    $this->backupFile = $backupFile;
  }
  
  public function getBackupFile()
  {
    return $this->backupFile;
  }
  
  public function setBackupSchedule($backupSchedule)
  {
    $this->backupSchedule = $backupSchedule;
  }
  
  public function getBackupSchedule()
  {
    return $this->backupSchedule;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(BackendServer::class, 'Google_Service_WorkloadManager_BackendServer');
