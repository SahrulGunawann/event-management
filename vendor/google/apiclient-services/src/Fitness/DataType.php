<?php


namespace Google\Service\Fitness;

class DataType extends \Google\Collection
{
  protected $collection_key = 'field';
  protected $fieldType = DataTypeField::class;
  protected $fieldDataType = 'array';
  
  public $name;

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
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


class_alias(DataType::class, 'Google_Service_Fitness_DataType');
