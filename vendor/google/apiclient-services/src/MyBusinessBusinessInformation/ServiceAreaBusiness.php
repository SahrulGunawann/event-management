<?php


namespace Google\Service\MyBusinessBusinessInformation;

class ServiceAreaBusiness extends \Google\Model
{
  
  public const BUSINESS_TYPE_BUSINESS_TYPE_UNSPECIFIED = 'BUSINESS_TYPE_UNSPECIFIED';
  
  public const BUSINESS_TYPE_CUSTOMER_LOCATION_ONLY = 'CUSTOMER_LOCATION_ONLY';
  
  public const BUSINESS_TYPE_CUSTOMER_AND_BUSINESS_LOCATION = 'CUSTOMER_AND_BUSINESS_LOCATION';
  
  public $businessType;
  protected $placesType = Places::class;
  protected $placesDataType = '';
  
  public $regionCode;

  
  public function setBusinessType($businessType)
  {
    $this->businessType = $businessType;
  }
  
  public function getBusinessType()
  {
    return $this->businessType;
  }
  
  public function setPlaces(Places $places)
  {
    $this->places = $places;
  }
  
  public function getPlaces()
  {
    return $this->places;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(ServiceAreaBusiness::class, 'Google_Service_MyBusinessBusinessInformation_ServiceAreaBusiness');
