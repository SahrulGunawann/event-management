<?php


namespace Google\Service\Dfareporting;

class FieldFilter extends \Google\Model
{
  
  public const MATCH_TYPE_LHS_MATCH_TYPE_UNKNOWN = 'LHS_MATCH_TYPE_UNKNOWN';
  
  public const MATCH_TYPE_EQUALS_OR_UNRESTRICTED = 'EQUALS_OR_UNRESTRICTED';
  
  public const MATCH_TYPE_EQUALS = 'EQUALS';
  
  public const MATCH_TYPE_UNRESTRICTED = 'UNRESTRICTED';
  
  public const MATCH_TYPE_NOT_EQUALS = 'NOT_EQUALS';
  
  public const VALUE_TYPE_RHS_VALUE_TYPE_UNKNOWN = 'RHS_VALUE_TYPE_UNKNOWN';
  
  public const VALUE_TYPE_STRING = 'STRING';
  
  public const VALUE_TYPE_REQUEST = 'REQUEST';
  
  public const VALUE_TYPE_BOOL = 'BOOL';
  
  public const VALUE_TYPE_DEPENDENT = 'DEPENDENT';
  
  public $boolValue;
  protected $dependentFieldValueType = DependentFieldValue::class;
  protected $dependentFieldValueDataType = '';
  
  public $fieldId;
  
  public $matchType;
  protected $requestValueType = RequestValue::class;
  protected $requestValueDataType = '';
  
  public $stringValue;
  
  public $valueType;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setDependentFieldValue(DependentFieldValue $dependentFieldValue)
  {
    $this->dependentFieldValue = $dependentFieldValue;
  }
  
  public function getDependentFieldValue()
  {
    return $this->dependentFieldValue;
  }
  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setMatchType($matchType)
  {
    $this->matchType = $matchType;
  }
  
  public function getMatchType()
  {
    return $this->matchType;
  }
  
  public function setRequestValue(RequestValue $requestValue)
  {
    $this->requestValue = $requestValue;
  }
  
  public function getRequestValue()
  {
    return $this->requestValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(FieldFilter::class, 'Google_Service_Dfareporting_FieldFilter');
