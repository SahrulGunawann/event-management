<?php


namespace Google\Service\MigrationCenterAPI;

class PostgreSqlProperty extends \Google\Model
{
  
  public $enabled;
  
  public $numericValue;
  
  public $property;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setNumericValue($numericValue)
  {
    $this->numericValue = $numericValue;
  }
  
  public function getNumericValue()
  {
    return $this->numericValue;
  }
  
  public function setProperty($property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(PostgreSqlProperty::class, 'Google_Service_MigrationCenterAPI_PostgreSqlProperty');
