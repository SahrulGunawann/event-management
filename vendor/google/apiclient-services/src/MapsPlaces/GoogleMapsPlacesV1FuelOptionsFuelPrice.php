<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1FuelOptionsFuelPrice extends \Google\Model
{
  
  public const TYPE_FUEL_TYPE_UNSPECIFIED = 'FUEL_TYPE_UNSPECIFIED';
  
  public const TYPE_DIESEL = 'DIESEL';
  
  public const TYPE_DIESEL_PLUS = 'DIESEL_PLUS';
  
  public const TYPE_REGULAR_UNLEADED = 'REGULAR_UNLEADED';
  
  public const TYPE_MIDGRADE = 'MIDGRADE';
  
  public const TYPE_PREMIUM = 'PREMIUM';
  
  public const TYPE_SP91 = 'SP91';
  
  public const TYPE_SP91_E10 = 'SP91_E10';
  
  public const TYPE_SP92 = 'SP92';
  
  public const TYPE_SP95 = 'SP95';
  
  public const TYPE_SP95_E10 = 'SP95_E10';
  
  public const TYPE_SP98 = 'SP98';
  
  public const TYPE_SP99 = 'SP99';
  
  public const TYPE_SP100 = 'SP100';
  
  public const TYPE_LPG = 'LPG';
  
  public const TYPE_E80 = 'E80';
  
  public const TYPE_E85 = 'E85';
  
  public const TYPE_E100 = 'E100';
  
  public const TYPE_METHANE = 'METHANE';
  
  public const TYPE_BIO_DIESEL = 'BIO_DIESEL';
  
  public const TYPE_TRUCK_DIESEL = 'TRUCK_DIESEL';
  protected $priceType = GoogleTypeMoney::class;
  protected $priceDataType = '';
  
  public $type;
  
  public $updateTime;

  
  public function setPrice(GoogleTypeMoney $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleMapsPlacesV1FuelOptionsFuelPrice::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1FuelOptionsFuelPrice');
