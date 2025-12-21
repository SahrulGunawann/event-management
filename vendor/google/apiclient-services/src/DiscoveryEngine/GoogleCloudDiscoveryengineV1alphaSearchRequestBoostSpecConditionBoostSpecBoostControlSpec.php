<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestBoostSpecConditionBoostSpecBoostControlSpec extends \Google\Collection
{
  
  public const ATTRIBUTE_TYPE_ATTRIBUTE_TYPE_UNSPECIFIED = 'ATTRIBUTE_TYPE_UNSPECIFIED';
  
  public const ATTRIBUTE_TYPE_NUMERICAL = 'NUMERICAL';
  
  public const ATTRIBUTE_TYPE_FRESHNESS = 'FRESHNESS';
  
  public const INTERPOLATION_TYPE_INTERPOLATION_TYPE_UNSPECIFIED = 'INTERPOLATION_TYPE_UNSPECIFIED';
  
  public const INTERPOLATION_TYPE_LINEAR = 'LINEAR';
  protected $collection_key = 'controlPoints';
  
  public $attributeType;
  protected $controlPointsType = GoogleCloudDiscoveryengineV1alphaSearchRequestBoostSpecConditionBoostSpecBoostControlSpecControlPoint::class;
  protected $controlPointsDataType = 'array';
  
  public $fieldName;
  
  public $interpolationType;

  
  public function setAttributeType($attributeType)
  {
    $this->attributeType = $attributeType;
  }
  
  public function getAttributeType()
  {
    return $this->attributeType;
  }
  
  public function setControlPoints($controlPoints)
  {
    $this->controlPoints = $controlPoints;
  }
  
  public function getControlPoints()
  {
    return $this->controlPoints;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setInterpolationType($interpolationType)
  {
    $this->interpolationType = $interpolationType;
  }
  
  public function getInterpolationType()
  {
    return $this->interpolationType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestBoostSpecConditionBoostSpecBoostControlSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestBoostSpecConditionBoostSpecBoostControlSpec');
