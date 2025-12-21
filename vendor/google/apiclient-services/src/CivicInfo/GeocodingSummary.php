<?php


namespace Google\Service\CivicInfo;

class GeocodingSummary extends \Google\Model
{
  
  public $addressUnderstood;
  protected $featureIdType = FeatureIdProto::class;
  protected $featureIdDataType = '';
  
  public $featureType;
  public $positionPrecisionMeters;
  
  public $queryString;

  
  public function setAddressUnderstood($addressUnderstood)
  {
    $this->addressUnderstood = $addressUnderstood;
  }
  
  public function getAddressUnderstood()
  {
    return $this->addressUnderstood;
  }
  
  public function setFeatureId(FeatureIdProto $featureId)
  {
    $this->featureId = $featureId;
  }
  
  public function getFeatureId()
  {
    return $this->featureId;
  }
  
  public function setFeatureType($featureType)
  {
    $this->featureType = $featureType;
  }
  
  public function getFeatureType()
  {
    return $this->featureType;
  }
  public function setPositionPrecisionMeters($positionPrecisionMeters)
  {
    $this->positionPrecisionMeters = $positionPrecisionMeters;
  }
  public function getPositionPrecisionMeters()
  {
    return $this->positionPrecisionMeters;
  }
  
  public function setQueryString($queryString)
  {
    $this->queryString = $queryString;
  }
  
  public function getQueryString()
  {
    return $this->queryString;
  }
}


class_alias(GeocodingSummary::class, 'Google_Service_CivicInfo_GeocodingSummary');
