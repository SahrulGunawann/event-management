<?php


namespace Google\Service\Bigquery;

class QueryParameter extends \Google\Model
{
  
  public $name;
  protected $parameterTypeType = QueryParameterType::class;
  protected $parameterTypeDataType = '';
  protected $parameterValueType = QueryParameterValue::class;
  protected $parameterValueDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameterType(QueryParameterType $parameterType)
  {
    $this->parameterType = $parameterType;
  }
  
  public function getParameterType()
  {
    return $this->parameterType;
  }
  
  public function setParameterValue(QueryParameterValue $parameterValue)
  {
    $this->parameterValue = $parameterValue;
  }
  
  public function getParameterValue()
  {
    return $this->parameterValue;
  }
}


class_alias(QueryParameter::class, 'Google_Service_Bigquery_QueryParameter');
