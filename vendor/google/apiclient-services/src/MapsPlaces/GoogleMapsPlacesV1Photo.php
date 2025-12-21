<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1Photo extends \Google\Collection
{
  protected $collection_key = 'authorAttributions';
  protected $authorAttributionsType = GoogleMapsPlacesV1AuthorAttribution::class;
  protected $authorAttributionsDataType = 'array';
  
  public $flagContentUri;
  
  public $googleMapsUri;
  
  public $heightPx;
  
  public $name;
  
  public $widthPx;

  
  public function setAuthorAttributions($authorAttributions)
  {
    $this->authorAttributions = $authorAttributions;
  }
  
  public function getAuthorAttributions()
  {
    return $this->authorAttributions;
  }
  
  public function setFlagContentUri($flagContentUri)
  {
    $this->flagContentUri = $flagContentUri;
  }
  
  public function getFlagContentUri()
  {
    return $this->flagContentUri;
  }
  
  public function setGoogleMapsUri($googleMapsUri)
  {
    $this->googleMapsUri = $googleMapsUri;
  }
  
  public function getGoogleMapsUri()
  {
    return $this->googleMapsUri;
  }
  
  public function setHeightPx($heightPx)
  {
    $this->heightPx = $heightPx;
  }
  
  public function getHeightPx()
  {
    return $this->heightPx;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWidthPx($widthPx)
  {
    $this->widthPx = $widthPx;
  }
  
  public function getWidthPx()
  {
    return $this->widthPx;
  }
}


class_alias(GoogleMapsPlacesV1Photo::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1Photo');
