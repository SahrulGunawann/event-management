<?php


namespace Google\Service\Books;

class VolumeSaleInfoOffers extends \Google\Model
{
  
  public $finskyOfferType;
  
  public $giftable;
  protected $listPriceType = VolumeSaleInfoOffersListPrice::class;
  protected $listPriceDataType = '';
  protected $rentalDurationType = VolumeSaleInfoOffersRentalDuration::class;
  protected $rentalDurationDataType = '';
  protected $retailPriceType = VolumeSaleInfoOffersRetailPrice::class;
  protected $retailPriceDataType = '';

  
  public function setFinskyOfferType($finskyOfferType)
  {
    $this->finskyOfferType = $finskyOfferType;
  }
  
  public function getFinskyOfferType()
  {
    return $this->finskyOfferType;
  }
  
  public function setGiftable($giftable)
  {
    $this->giftable = $giftable;
  }
  
  public function getGiftable()
  {
    return $this->giftable;
  }
  
  public function setListPrice(VolumeSaleInfoOffersListPrice $listPrice)
  {
    $this->listPrice = $listPrice;
  }
  
  public function getListPrice()
  {
    return $this->listPrice;
  }
  
  public function setRentalDuration(VolumeSaleInfoOffersRentalDuration $rentalDuration)
  {
    $this->rentalDuration = $rentalDuration;
  }
  
  public function getRentalDuration()
  {
    return $this->rentalDuration;
  }
  
  public function setRetailPrice(VolumeSaleInfoOffersRetailPrice $retailPrice)
  {
    $this->retailPrice = $retailPrice;
  }
  
  public function getRetailPrice()
  {
    return $this->retailPrice;
  }
}


class_alias(VolumeSaleInfoOffers::class, 'Google_Service_Books_VolumeSaleInfoOffers');
