<?php


namespace Google\Service\OracleDatabase;

class DbNode extends \Google\Model
{
  
  public $name;
  protected $propertiesType = DbNodeProperties::class;
  protected $propertiesDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties(DbNodeProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(DbNode::class, 'Google_Service_OracleDatabase_DbNode');
