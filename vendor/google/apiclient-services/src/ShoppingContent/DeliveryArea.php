<?php


namespace Google\Service\ShoppingContent;

class DeliveryArea extends \Google\Model
{
  
  public $countryCode;
  protected $postalCodeRangeType = DeliveryAreaPostalCodeRange::class;
  protected $postalCodeRangeDataType = '';
  
  public $regionCode;

  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setPostalCodeRange(DeliveryAreaPostalCodeRange $postalCodeRange)
  {
    $this->postalCodeRange = $postalCodeRange;
  }
  
  public function getPostalCodeRange()
  {
    return $this->postalCodeRange;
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


class_alias(DeliveryArea::class, 'Google_Service_ShoppingContent_DeliveryArea');
