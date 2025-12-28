<?php


namespace Google\Service\OracleDatabase;

class DbSystemInitialStorageSize extends \Google\Model
{
  
  public $name;
  protected $propertiesType = DbSystemInitialStorageSizeProperties::class;
  protected $propertiesDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties(DbSystemInitialStorageSizeProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(DbSystemInitialStorageSize::class, 'Google_Service_OracleDatabase_DbSystemInitialStorageSize');
