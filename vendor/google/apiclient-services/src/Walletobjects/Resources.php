<?php


namespace Google\Service\Walletobjects;

class Resources extends \Google\Collection
{
  protected $collection_key = 'transitObjects';
  protected $eventTicketClassesType = EventTicketClass::class;
  protected $eventTicketClassesDataType = 'array';
  protected $eventTicketObjectsType = EventTicketObject::class;
  protected $eventTicketObjectsDataType = 'array';
  protected $flightClassesType = FlightClass::class;
  protected $flightClassesDataType = 'array';
  protected $flightObjectsType = FlightObject::class;
  protected $flightObjectsDataType = 'array';
  protected $genericClassesType = GenericClass::class;
  protected $genericClassesDataType = 'array';
  protected $genericObjectsType = GenericObject::class;
  protected $genericObjectsDataType = 'array';
  protected $giftCardClassesType = GiftCardClass::class;
  protected $giftCardClassesDataType = 'array';
  protected $giftCardObjectsType = GiftCardObject::class;
  protected $giftCardObjectsDataType = 'array';
  protected $loyaltyClassesType = LoyaltyClass::class;
  protected $loyaltyClassesDataType = 'array';
  protected $loyaltyObjectsType = LoyaltyObject::class;
  protected $loyaltyObjectsDataType = 'array';
  protected $offerClassesType = OfferClass::class;
  protected $offerClassesDataType = 'array';
  protected $offerObjectsType = OfferObject::class;
  protected $offerObjectsDataType = 'array';
  protected $transitClassesType = TransitClass::class;
  protected $transitClassesDataType = 'array';
  protected $transitObjectsType = TransitObject::class;
  protected $transitObjectsDataType = 'array';

  
  public function setEventTicketClasses($eventTicketClasses)
  {
    $this->eventTicketClasses = $eventTicketClasses;
  }
  
  public function getEventTicketClasses()
  {
    return $this->eventTicketClasses;
  }
  
  public function setEventTicketObjects($eventTicketObjects)
  {
    $this->eventTicketObjects = $eventTicketObjects;
  }
  
  public function getEventTicketObjects()
  {
    return $this->eventTicketObjects;
  }
  
  public function setFlightClasses($flightClasses)
  {
    $this->flightClasses = $flightClasses;
  }
  
  public function getFlightClasses()
  {
    return $this->flightClasses;
  }
  
  public function setFlightObjects($flightObjects)
  {
    $this->flightObjects = $flightObjects;
  }
  
  public function getFlightObjects()
  {
    return $this->flightObjects;
  }
  
  public function setGenericClasses($genericClasses)
  {
    $this->genericClasses = $genericClasses;
  }
  
  public function getGenericClasses()
  {
    return $this->genericClasses;
  }
  
  public function setGenericObjects($genericObjects)
  {
    $this->genericObjects = $genericObjects;
  }
  
  public function getGenericObjects()
  {
    return $this->genericObjects;
  }
  
  public function setGiftCardClasses($giftCardClasses)
  {
    $this->giftCardClasses = $giftCardClasses;
  }
  
  public function getGiftCardClasses()
  {
    return $this->giftCardClasses;
  }
  
  public function setGiftCardObjects($giftCardObjects)
  {
    $this->giftCardObjects = $giftCardObjects;
  }
  
  public function getGiftCardObjects()
  {
    return $this->giftCardObjects;
  }
  
  public function setLoyaltyClasses($loyaltyClasses)
  {
    $this->loyaltyClasses = $loyaltyClasses;
  }
  
  public function getLoyaltyClasses()
  {
    return $this->loyaltyClasses;
  }
  
  public function setLoyaltyObjects($loyaltyObjects)
  {
    $this->loyaltyObjects = $loyaltyObjects;
  }
  
  public function getLoyaltyObjects()
  {
    return $this->loyaltyObjects;
  }
  
  public function setOfferClasses($offerClasses)
  {
    $this->offerClasses = $offerClasses;
  }
  
  public function getOfferClasses()
  {
    return $this->offerClasses;
  }
  
  public function setOfferObjects($offerObjects)
  {
    $this->offerObjects = $offerObjects;
  }
  
  public function getOfferObjects()
  {
    return $this->offerObjects;
  }
  
  public function setTransitClasses($transitClasses)
  {
    $this->transitClasses = $transitClasses;
  }
  
  public function getTransitClasses()
  {
    return $this->transitClasses;
  }
  
  public function setTransitObjects($transitObjects)
  {
    $this->transitObjects = $transitObjects;
  }
  
  public function getTransitObjects()
  {
    return $this->transitObjects;
  }
}


class_alias(Resources::class, 'Google_Service_Walletobjects_Resources');
