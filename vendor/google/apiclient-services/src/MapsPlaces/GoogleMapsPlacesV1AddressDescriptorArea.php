<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1AddressDescriptorArea extends \Google\Model
{
  
  public const CONTAINMENT_CONTAINMENT_UNSPECIFIED = 'CONTAINMENT_UNSPECIFIED';
  
  public const CONTAINMENT_WITHIN = 'WITHIN';
  
  public const CONTAINMENT_OUTSKIRTS = 'OUTSKIRTS';
  
  public const CONTAINMENT_NEAR = 'NEAR';
  
  public $containment;
  protected $displayNameType = GoogleTypeLocalizedText::class;
  protected $displayNameDataType = '';
  
  public $name;
  
  public $placeId;

  
  public function setContainment($containment)
  {
    $this->containment = $containment;
  }
  
  public function getContainment()
  {
    return $this->containment;
  }
  
  public function setDisplayName(GoogleTypeLocalizedText $displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlaceId($placeId)
  {
    $this->placeId = $placeId;
  }
  
  public function getPlaceId()
  {
    return $this->placeId;
  }
}


class_alias(GoogleMapsPlacesV1AddressDescriptorArea::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1AddressDescriptorArea');
