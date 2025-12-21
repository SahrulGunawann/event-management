<?php


namespace Google\Service\Spanner;

class Statement extends \Google\Model
{
  protected $paramTypesType = Type::class;
  protected $paramTypesDataType = 'map';
  
  public $params;
  
  public $sql;

  
  public function setParamTypes($paramTypes)
  {
    $this->paramTypes = $paramTypes;
  }
  
  public function getParamTypes()
  {
    return $this->paramTypes;
  }
  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setSql($sql)
  {
    $this->sql = $sql;
  }
  
  public function getSql()
  {
    return $this->sql;
  }
}


class_alias(Statement::class, 'Google_Service_Spanner_Statement');
