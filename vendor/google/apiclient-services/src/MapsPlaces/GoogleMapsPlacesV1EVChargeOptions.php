<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1EVChargeOptions extends \Google\Collection
{
  protected $collection_key = 'connectorAggregation';
  protected $connectorAggregationType = GoogleMapsPlacesV1EVChargeOptionsConnectorAggregation::class;
  protected $connectorAggregationDataType = 'array';
  
  public $connectorCount;

  
  public function setConnectorAggregation($connectorAggregation)
  {
    $this->connectorAggregation = $connectorAggregation;
  }
  
  public function getConnectorAggregation()
  {
    return $this->connectorAggregation;
  }
  
  public function setConnectorCount($connectorCount)
  {
    $this->connectorCount = $connectorCount;
  }
  
  public function getConnectorCount()
  {
    return $this->connectorCount;
  }
}


class_alias(GoogleMapsPlacesV1EVChargeOptions::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1EVChargeOptions');
