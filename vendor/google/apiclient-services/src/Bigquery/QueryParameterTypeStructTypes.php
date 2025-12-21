<?php


namespace Google\Service\Bigquery;

class QueryParameterTypeStructTypes extends \Google\Model
{
  
  public $description;
  
  public $name;
  protected $typeType = QueryParameterType::class;
  protected $typeDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType(QueryParameterType $type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(QueryParameterTypeStructTypes::class, 'Google_Service_Bigquery_QueryParameterTypeStructTypes');
