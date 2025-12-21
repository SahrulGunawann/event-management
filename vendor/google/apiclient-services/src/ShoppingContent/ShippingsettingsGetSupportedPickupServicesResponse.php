<?php


namespace Google\Service\ShoppingContent;

class ShippingsettingsGetSupportedPickupServicesResponse extends \Google\Collection
{
  protected $collection_key = 'pickupServices';
  
  public $kind;
  protected $pickupServicesType = PickupServicesPickupService::class;
  protected $pickupServicesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPickupServices($pickupServices)
  {
    $this->pickupServices = $pickupServices;
  }
  
  public function getPickupServices()
  {
    return $this->pickupServices;
  }
}


class_alias(ShippingsettingsGetSupportedPickupServicesResponse::class, 'Google_Service_ShoppingContent_ShippingsettingsGetSupportedPickupServicesResponse');
