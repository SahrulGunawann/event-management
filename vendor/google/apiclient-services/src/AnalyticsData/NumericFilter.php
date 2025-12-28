<?php


namespace Google\Service\AnalyticsData;

class NumericFilter extends \Google\Model
{
  
  public const OPERATION_OPERATION_UNSPECIFIED = 'OPERATION_UNSPECIFIED';
  
  public const OPERATION_EQUAL = 'EQUAL';
  
  public const OPERATION_LESS_THAN = 'LESS_THAN';
  
  public const OPERATION_LESS_THAN_OR_EQUAL = 'LESS_THAN_OR_EQUAL';
  
  public const OPERATION_GREATER_THAN = 'GREATER_THAN';
  
  public const OPERATION_GREATER_THAN_OR_EQUAL = 'GREATER_THAN_OR_EQUAL';
  
  public $operation;
  protected $valueType = NumericValue::class;
  protected $valueDataType = '';

  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setValue(NumericValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(NumericFilter::class, 'Google_Service_AnalyticsData_NumericFilter');
