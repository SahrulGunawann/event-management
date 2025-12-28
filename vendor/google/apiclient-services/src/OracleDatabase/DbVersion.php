<?php


namespace Google\Service\OracleDatabase;

class DbVersion extends \Google\Model
{
  
  public $name;
  protected $propertiesType = DbVersionProperties::class;
  protected $propertiesDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties(DbVersionProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(DbVersion::class, 'Google_Service_OracleDatabase_DbVersion');
