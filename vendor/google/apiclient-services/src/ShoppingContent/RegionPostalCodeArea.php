<?php


namespace Google\Service\ShoppingContent;

class RegionPostalCodeArea extends \Google\Collection
{
  protected $collection_key = 'postalCodes';
  protected $postalCodesType = RegionPostalCodeAreaPostalCodeRange::class;
  protected $postalCodesDataType = 'array';
  
  public $regionCode;

  
  public function setPostalCodes($postalCodes)
  {
    $this->postalCodes = $postalCodes;
  }
  
  public function getPostalCodes()
  {
    return $this->postalCodes;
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


class_alias(RegionPostalCodeArea::class, 'Google_Service_ShoppingContent_RegionPostalCodeArea');
