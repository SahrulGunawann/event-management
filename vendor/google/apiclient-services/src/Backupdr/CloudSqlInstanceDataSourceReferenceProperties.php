<?php


namespace Google\Service\Backupdr;

class CloudSqlInstanceDataSourceReferenceProperties extends \Google\Model
{
  
  public $databaseInstalledVersion;
  
  public $instanceCreateTime;
  
  public $instanceTier;
  
  public $name;

  
  public function setDatabaseInstalledVersion($databaseInstalledVersion)
  {
    $this->databaseInstalledVersion = $databaseInstalledVersion;
  }
  
  public function getDatabaseInstalledVersion()
  {
    return $this->databaseInstalledVersion;
  }
  
  public function setInstanceCreateTime($instanceCreateTime)
  {
    $this->instanceCreateTime = $instanceCreateTime;
  }
  
  public function getInstanceCreateTime()
  {
    return $this->instanceCreateTime;
  }
  
  public function setInstanceTier($instanceTier)
  {
    $this->instanceTier = $instanceTier;
  }
  
  public function getInstanceTier()
  {
    return $this->instanceTier;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(CloudSqlInstanceDataSourceReferenceProperties::class, 'Google_Service_Backupdr_CloudSqlInstanceDataSourceReferenceProperties');
