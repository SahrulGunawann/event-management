<?php


namespace Google\Service\Dfareporting;

class ProximityFilter extends \Google\Model
{
  
  public const RADIUS_BUCKET_TYPE_RADIUS_BUCKET_TYPE_UNKNOWN = 'RADIUS_BUCKET_TYPE_UNKNOWN';
  
  public const RADIUS_BUCKET_TYPE_SMALL = 'SMALL';
  
  public const RADIUS_BUCKET_TYPE_MEDIUM = 'MEDIUM';
  
  public const RADIUS_BUCKET_TYPE_LARGE = 'LARGE';
  
  public const RADIUS_BUCKET_TYPE_MULTI_REGIONAL = 'MULTI_REGIONAL';
  
  public const RADIUS_BUCKET_TYPE_NATIONAL = 'NATIONAL';
  
  public const RADIUS_UNIT_TYPE_RADIUS_UNIT_TYPE_UNKNOWN = 'RADIUS_UNIT_TYPE_UNKNOWN';
  
  public const RADIUS_UNIT_TYPE_KILOMETERS = 'KILOMETERS';
  
  public const RADIUS_UNIT_TYPE_MILES = 'MILES';
  
  public $fieldId;
  
  public $radiusBucketType;
  
  public $radiusUnitType;
  
  public $radiusValue;

  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setRadiusBucketType($radiusBucketType)
  {
    $this->radiusBucketType = $radiusBucketType;
  }
  
  public function getRadiusBucketType()
  {
    return $this->radiusBucketType;
  }
  
  public function setRadiusUnitType($radiusUnitType)
  {
    $this->radiusUnitType = $radiusUnitType;
  }
  
  public function getRadiusUnitType()
  {
    return $this->radiusUnitType;
  }
  
  public function setRadiusValue($radiusValue)
  {
    $this->radiusValue = $radiusValue;
  }
  
  public function getRadiusValue()
  {
    return $this->radiusValue;
  }
}


class_alias(ProximityFilter::class, 'Google_Service_Dfareporting_ProximityFilter');
