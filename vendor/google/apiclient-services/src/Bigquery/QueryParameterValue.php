<?php


namespace Google\Service\Bigquery;

class QueryParameterValue extends \Google\Collection
{
  protected $collection_key = 'arrayValues';
  protected $arrayValuesType = QueryParameterValue::class;
  protected $arrayValuesDataType = 'array';
  protected $rangeValueType = RangeValue::class;
  protected $rangeValueDataType = '';
  protected $structValuesType = QueryParameterValue::class;
  protected $structValuesDataType = 'map';
  
  public $value;

  
  public function setArrayValues($arrayValues)
  {
    $this->arrayValues = $arrayValues;
  }
  
  public function getArrayValues()
  {
    return $this->arrayValues;
  }
  
  public function setRangeValue(RangeValue $rangeValue)
  {
    $this->rangeValue = $rangeValue;
  }
  
  public function getRangeValue()
  {
    return $this->rangeValue;
  }
  
  public function setStructValues($structValues)
  {
    $this->structValues = $structValues;
  }
  
  public function getStructValues()
  {
    return $this->structValues;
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


class_alias(QueryParameterValue::class, 'Google_Service_Bigquery_QueryParameterValue');
