<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1SearchTextRequestEVOptions extends \Google\Collection
{
  protected $collection_key = 'connectorTypes';
  
  public $connectorTypes;
  
  public $minimumChargingRateKw;

  
  public function setConnectorTypes($connectorTypes)
  {
    $this->connectorTypes = $connectorTypes;
  }
  
  public function getConnectorTypes()
  {
    return $this->connectorTypes;
  }
  public function setMinimumChargingRateKw($minimumChargingRateKw)
  {
    $this->minimumChargingRateKw = $minimumChargingRateKw;
  }
  public function getMinimumChargingRateKw()
  {
    return $this->minimumChargingRateKw;
  }
}


class_alias(GoogleMapsPlacesV1SearchTextRequestEVOptions::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1SearchTextRequestEVOptions');
