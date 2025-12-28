<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityReportQueryMetric extends \Google\Model
{
  
  public $aggregationFunction;
  
  public $alias;
  
  public $name;
  
  public $operator;
  
  public $value;

  
  public function setAggregationFunction($aggregationFunction)
  {
    $this->aggregationFunction = $aggregationFunction;
  }
  
  public function getAggregationFunction()
  {
    return $this->aggregationFunction;
  }
  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudApigeeV1SecurityReportQueryMetric::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityReportQueryMetric');
