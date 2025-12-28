<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ParameterDefinition extends \Google\Collection
{
  
  public const PARAMETER_TYPE_PARAMETER_TYPE_UNSPECIFIED = 'PARAMETER_TYPE_UNSPECIFIED';
  
  public const PARAMETER_TYPE_INT64 = 'INT64';
  
  public const PARAMETER_TYPE_STRING = 'STRING';
  
  public const PARAMETER_TYPE_DOUBLE = 'DOUBLE';
  
  public const PARAMETER_TYPE_BOOLEAN = 'BOOLEAN';
  protected $collection_key = 'allowedValues';
  protected $allowedValuesType = GoogleCloudChannelV1Value::class;
  protected $allowedValuesDataType = 'array';
  protected $maxValueType = GoogleCloudChannelV1Value::class;
  protected $maxValueDataType = '';
  protected $minValueType = GoogleCloudChannelV1Value::class;
  protected $minValueDataType = '';
  
  public $name;
  
  public $optional;
  
  public $parameterType;

  
  public function setAllowedValues($allowedValues)
  {
    $this->allowedValues = $allowedValues;
  }
  
  public function getAllowedValues()
  {
    return $this->allowedValues;
  }
  
  public function setMaxValue(GoogleCloudChannelV1Value $maxValue)
  {
    $this->maxValue = $maxValue;
  }
  
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  
  public function setMinValue(GoogleCloudChannelV1Value $minValue)
  {
    $this->minValue = $minValue;
  }
  
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptional($optional)
  {
    $this->optional = $optional;
  }
  
  public function getOptional()
  {
    return $this->optional;
  }
  
  public function setParameterType($parameterType)
  {
    $this->parameterType = $parameterType;
  }
  
  public function getParameterType()
  {
    return $this->parameterType;
  }
}


class_alias(GoogleCloudChannelV1ParameterDefinition::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ParameterDefinition');
