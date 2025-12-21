<?php


namespace Google\Service\Bigquery;

class SystemVariables extends \Google\Model
{
  protected $typesType = StandardSqlDataType::class;
  protected $typesDataType = 'map';
  
  public $values;

  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(SystemVariables::class, 'Google_Service_Bigquery_SystemVariables');
