<?php


namespace Google\Service\RealTimeBidding;

class AdvertiserAndBrand extends \Google\Model
{
  
  public $advertiserId;
  
  public $advertiserName;
  
  public $brandId;
  
  public $brandName;

  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAdvertiserName($advertiserName)
  {
    $this->advertiserName = $advertiserName;
  }
  
  public function getAdvertiserName()
  {
    return $this->advertiserName;
  }
  
  public function setBrandId($brandId)
  {
    $this->brandId = $brandId;
  }
  
  public function getBrandId()
  {
    return $this->brandId;
  }
  
  public function setBrandName($brandName)
  {
    $this->brandName = $brandName;
  }
  
  public function getBrandName()
  {
    return $this->brandName;
  }
}


class_alias(AdvertiserAndBrand::class, 'Google_Service_RealTimeBidding_AdvertiserAndBrand');
