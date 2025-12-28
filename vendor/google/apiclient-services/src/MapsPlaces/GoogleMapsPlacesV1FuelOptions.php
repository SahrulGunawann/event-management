<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1FuelOptions extends \Google\Collection
{
  protected $collection_key = 'fuelPrices';
  protected $fuelPricesType = GoogleMapsPlacesV1FuelOptionsFuelPrice::class;
  protected $fuelPricesDataType = 'array';

  
  public function setFuelPrices($fuelPrices)
  {
    $this->fuelPrices = $fuelPrices;
  }
  
  public function getFuelPrices()
  {
    return $this->fuelPrices;
  }
}


class_alias(GoogleMapsPlacesV1FuelOptions::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1FuelOptions');
