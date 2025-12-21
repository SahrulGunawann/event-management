<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ParameterSpec extends \Google\Collection
{
  
  public const SCALE_TYPE_NONE = 'NONE';
  
  public const SCALE_TYPE_UNIT_LINEAR_SCALE = 'UNIT_LINEAR_SCALE';
  
  public const SCALE_TYPE_UNIT_LOG_SCALE = 'UNIT_LOG_SCALE';
  
  public const SCALE_TYPE_UNIT_REVERSE_LOG_SCALE = 'UNIT_REVERSE_LOG_SCALE';
  
  public const TYPE_PARAMETER_TYPE_UNSPECIFIED = 'PARAMETER_TYPE_UNSPECIFIED';
  
  public const TYPE_DOUBLE = 'DOUBLE';
  
  public const TYPE_INTEGER = 'INTEGER';
  
  public const TYPE_CATEGORICAL = 'CATEGORICAL';
  
  public const TYPE_DISCRETE = 'DISCRETE';
  protected $collection_key = 'discreteValues';
  
  public $categoricalValues;
  
  public $discreteValues;
  
  public $maxValue;
  
  public $minValue;
  
  public $parameterName;
  
  public $scaleType;
  
  public $type;

  
  public function setCategoricalValues($categoricalValues)
  {
    $this->categoricalValues = $categoricalValues;
  }
  
  public function getCategoricalValues()
  {
    return $this->categoricalValues;
  }
  public function setDiscreteValues($discreteValues)
  {
    $this->discreteValues = $discreteValues;
  }
  public function getDiscreteValues()
  {
    return $this->discreteValues;
  }
  public function setMaxValue($maxValue)
  {
    $this->maxValue = $maxValue;
  }
  public function getMaxValue()
  {
    return $this->maxValue;
  }
  public function setMinValue($minValue)
  {
    $this->minValue = $minValue;
  }
  public function getMinValue()
  {
    return $this->minValue;
  }
  
  public function setParameterName($parameterName)
  {
    $this->parameterName = $parameterName;
  }
  
  public function getParameterName()
  {
    return $this->parameterName;
  }
  
  public function setScaleType($scaleType)
  {
    $this->scaleType = $scaleType;
  }
  
  public function getScaleType()
  {
    return $this->scaleType;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudMlV1ParameterSpec::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ParameterSpec');
