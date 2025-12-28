<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AddressDescriptor extends \Google\Collection
{
  protected $collection_key = 'landmarks';
  protected $areasType = GoogleMapsPlacesV1AddressDescriptorArea::class;
  protected $areasDataType = 'array';
  protected $landmarksType = GoogleMapsPlacesV1AddressDescriptorLandmark::class;
  protected $landmarksDataType = 'array';

  
  public function setAreas($areas)
  {
    $this->areas = $areas;
  }
  
  public function getAreas()
  {
    return $this->areas;
  }
  
  public function setLandmarks($landmarks)
  {
    $this->landmarks = $landmarks;
  }
  
  public function getLandmarks()
  {
    return $this->landmarks;
  }
}


class_alias(GoogleMapsPlacesV1AddressDescriptor::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AddressDescriptor');
