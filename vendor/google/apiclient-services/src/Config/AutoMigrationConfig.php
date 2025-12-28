<?php


namespace Google\Service\Config;

class AutoMigrationConfig extends \Google\Model
{
  
  public $autoMigrationEnabled;
  
  public $name;
  
  public $updateTime;

  
  public function setAutoMigrationEnabled($autoMigrationEnabled)
  {
    $this->autoMigrationEnabled = $autoMigrationEnabled;
  }
  
  public function getAutoMigrationEnabled()
  {
    return $this->autoMigrationEnabled;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(AutoMigrationConfig::class, 'Google_Service_Config_AutoMigrationConfig');
