<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlacePaymentOptions extends \Google\Model
{
  
  public $acceptsCashOnly;
  
  public $acceptsCreditCards;
  
  public $acceptsDebitCards;
  
  public $acceptsNfc;

  
  public function setAcceptsCashOnly($acceptsCashOnly)
  {
    $this->acceptsCashOnly = $acceptsCashOnly;
  }
  
  public function getAcceptsCashOnly()
  {
    return $this->acceptsCashOnly;
  }
  
  public function setAcceptsCreditCards($acceptsCreditCards)
  {
    $this->acceptsCreditCards = $acceptsCreditCards;
  }
  
  public function getAcceptsCreditCards()
  {
    return $this->acceptsCreditCards;
  }
  
  public function setAcceptsDebitCards($acceptsDebitCards)
  {
    $this->acceptsDebitCards = $acceptsDebitCards;
  }
  
  public function getAcceptsDebitCards()
  {
    return $this->acceptsDebitCards;
  }
  
  public function setAcceptsNfc($acceptsNfc)
  {
    $this->acceptsNfc = $acceptsNfc;
  }
  
  public function getAcceptsNfc()
  {
    return $this->acceptsNfc;
  }
}


class_alias(GoogleMapsPlacesV1PlacePaymentOptions::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlacePaymentOptions');
