<?php


namespace Google\Service\AddressValidation;

class GoogleMapsAddressvalidationV1Geocode extends \Google\Collection
{
  protected $collection_key = 'placeTypes';
  protected $boundsType = GoogleGeoTypeViewport::class;
  protected $boundsDataType = '';
  
  public $featureSizeMeters;
  protected $locationType = GoogleTypeLatLng::class;
  protected $locationDataType = '';
  
  public $placeId;
  
  public $placeTypes;
  protected $plusCodeType = GoogleMapsAddressvalidationV1PlusCode::class;
  protected $plusCodeDataType = '';

  
  public function setBounds(GoogleGeoTypeViewport $bounds)
  {
    $this->bounds = $bounds;
  }
  
  public function getBounds()
  {
    return $this->bounds;
  }
  
  public function setFeatureSizeMeters($featureSizeMeters)
  {
    $this->featureSizeMeters = $featureSizeMeters;
  }
  
  public function getFeatureSizeMeters()
  {
    return $this->featureSizeMeters;
  }
  
  public function setLocation(GoogleTypeLatLng $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
  
  public function setPlaceTypes($placeTypes)
  {
    $this->placeTypes = $placeTypes;
  }
  
  public function getPlaceTypes()
  {
    return $this->placeTypes;
  }
  
  public function setPlusCode(GoogleMapsAddressvalidationV1PlusCode $plusCode)
  {
    $this->plusCode = $plusCode;
  }
  
  public function getPlusCode()
  {
    return $this->plusCode;
  }
}


class_alias(GoogleMapsAddressvalidationV1Geocode::class, 'Google_Service_AddressValidation_GoogleMapsAddressvalidationV1Geocode');
