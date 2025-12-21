<?php


namespace Google\Service\TagManager;

class VariableFormatValue extends \Google\Model
{
  public const CASE_CONVERSION_TYPE_none = 'none';
  
  public const CASE_CONVERSION_TYPE_lowercase = 'lowercase';
  
  public const CASE_CONVERSION_TYPE_uppercase = 'uppercase';
  
  public $caseConversionType;
  protected $convertFalseToValueType = Parameter::class;
  protected $convertFalseToValueDataType = '';
  protected $convertNullToValueType = Parameter::class;
  protected $convertNullToValueDataType = '';
  protected $convertTrueToValueType = Parameter::class;
  protected $convertTrueToValueDataType = '';
  protected $convertUndefinedToValueType = Parameter::class;
  protected $convertUndefinedToValueDataType = '';

  
  public function setCaseConversionType($caseConversionType)
  {
    $this->caseConversionType = $caseConversionType;
  }
  
  public function getCaseConversionType()
  {
    return $this->caseConversionType;
  }
  
  public function setConvertFalseToValue(Parameter $convertFalseToValue)
  {
    $this->convertFalseToValue = $convertFalseToValue;
  }
  
  public function getConvertFalseToValue()
  {
    return $this->convertFalseToValue;
  }
  
  public function setConvertNullToValue(Parameter $convertNullToValue)
  {
    $this->convertNullToValue = $convertNullToValue;
  }
  
  public function getConvertNullToValue()
  {
    return $this->convertNullToValue;
  }
  
  public function setConvertTrueToValue(Parameter $convertTrueToValue)
  {
    $this->convertTrueToValue = $convertTrueToValue;
  }
  
  public function getConvertTrueToValue()
  {
    return $this->convertTrueToValue;
  }
  
  public function setConvertUndefinedToValue(Parameter $convertUndefinedToValue)
  {
    $this->convertUndefinedToValue = $convertUndefinedToValue;
  }
  
  public function getConvertUndefinedToValue()
  {
    return $this->convertUndefinedToValue;
  }
}


class_alias(VariableFormatValue::class, 'Google_Service_TagManager_VariableFormatValue');
