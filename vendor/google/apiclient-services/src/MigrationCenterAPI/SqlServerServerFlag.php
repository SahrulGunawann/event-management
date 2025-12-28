<?php


namespace Google\Service\MigrationCenterAPI;

class SqlServerServerFlag extends \Google\Model
{
  
  public $serverFlagName;
  
  public $value;
  
  public $valueInUse;

  
  public function setServerFlagName($serverFlagName)
  {
    $this->serverFlagName = $serverFlagName;
  }
  
  public function getServerFlagName()
  {
    return $this->serverFlagName;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
  
  public function setValueInUse($valueInUse)
  {
    $this->valueInUse = $valueInUse;
  }
  
  public function getValueInUse()
  {
    return $this->valueInUse;
  }
}


class_alias(SqlServerServerFlag::class, 'Google_Service_MigrationCenterAPI_SqlServerServerFlag');
