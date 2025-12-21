<?php


namespace Google\Service\ShoppingContent;

class Region extends \Google\Model
{
  
  public $displayName;
  protected $geotargetAreaType = RegionGeoTargetArea::class;
  protected $geotargetAreaDataType = '';
  
  public $merchantId;
  protected $postalCodeAreaType = RegionPostalCodeArea::class;
  protected $postalCodeAreaDataType = '';
  
  public $regionId;
  
  public $regionalInventoryEligible;
  
  public $shippingEligible;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGeotargetArea(RegionGeoTargetArea $geotargetArea)
  {
    $this->geotargetArea = $geotargetArea;
  }
  
  public function getGeotargetArea()
  {
    return $this->geotargetArea;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
  
  public function setPostalCodeArea(RegionPostalCodeArea $postalCodeArea)
  {
    $this->postalCodeArea = $postalCodeArea;
  }
  
  public function getPostalCodeArea()
  {
    return $this->postalCodeArea;
  }
  
  public function setRegionId($regionId)
  {
    $this->regionId = $regionId;
  }
  
  public function getRegionId()
  {
    return $this->regionId;
  }
  
  public function setRegionalInventoryEligible($regionalInventoryEligible)
  {
    $this->regionalInventoryEligible = $regionalInventoryEligible;
  }
  
  public function getRegionalInventoryEligible()
  {
    return $this->regionalInventoryEligible;
  }
  
  public function setShippingEligible($shippingEligible)
  {
    $this->shippingEligible = $shippingEligible;
  }
  
  public function getShippingEligible()
  {
    return $this->shippingEligible;
  }
}


class_alias(Region::class, 'Google_Service_ShoppingContent_Region');
