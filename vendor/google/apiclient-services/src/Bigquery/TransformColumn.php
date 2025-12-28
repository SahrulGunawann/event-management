<?php


namespace Google\Service\Bigquery;

class TransformColumn extends \Google\Model
{
  
  public $name;
  
  public $transformSql;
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
  
  public function setTransformSql($transformSql)
  {
    $this->transformSql = $transformSql;
  }
  
  public function getTransformSql()
  {
    return $this->transformSql;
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


class_alias(TransformColumn::class, 'Google_Service_Bigquery_TransformColumn');
