<?php


namespace Google\Service\ShoppingContent;

class LiaOmnichannelExperience extends \Google\Collection
{
  protected $collection_key = 'pickupTypes';
  
  public $country;
  
  public $lsfType;
  
  public $pickupTypes;

  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setLsfType($lsfType)
  {
    $this->lsfType = $lsfType;
  }
  
  public function getLsfType()
  {
    return $this->lsfType;
  }
  
  public function setPickupTypes($pickupTypes)
  {
    $this->pickupTypes = $pickupTypes;
  }
  
  public function getPickupTypes()
  {
    return $this->pickupTypes;
  }
}


class_alias(LiaOmnichannelExperience::class, 'Google_Service_ShoppingContent_LiaOmnichannelExperience');
