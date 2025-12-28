<?php


namespace Google\Service\ShoppingContent;

class ShippingsettingsGetSupportedCarriersResponse extends \Google\Collection
{
  protected $collection_key = 'carriers';
  protected $carriersType = CarriersCarrier::class;
  protected $carriersDataType = 'array';
  
  public $kind;

  
  public function setCarriers($carriers)
  {
    $this->carriers = $carriers;
  }
  
  public function getCarriers()
  {
    return $this->carriers;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(ShippingsettingsGetSupportedCarriersResponse::class, 'Google_Service_ShoppingContent_ShippingsettingsGetSupportedCarriersResponse');
