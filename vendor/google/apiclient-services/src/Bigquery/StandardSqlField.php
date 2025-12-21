<?php


namespace Google\Service\Bigquery;

class StandardSqlField extends \Google\Model
{
  
  public $name;
  protected $typeType = StandardSqlDataType::class;
  protected $typeDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType(StandardSqlDataType $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(StandardSqlField::class, 'Google_Service_Bigquery_StandardSqlField');
