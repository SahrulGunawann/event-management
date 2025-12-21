<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceGoogleMapsLinks extends \Google\Model
{
  
  public $directionsUri;
  
  public $photosUri;
  
  public $placeUri;
  
  public $reviewsUri;
  
  public $writeAReviewUri;

  
  public function setDirectionsUri($directionsUri)
  {
    $this->directionsUri = $directionsUri;
  }
  
  public function getDirectionsUri()
  {
    return $this->directionsUri;
  }
  
  public function setPhotosUri($photosUri)
  {
    $this->photosUri = $photosUri;
  }
  
  public function getPhotosUri()
  {
    return $this->photosUri;
  }
  
  public function setPlaceUri($placeUri)
  {
    $this->placeUri = $placeUri;
  }
  
  public function getPlaceUri()
  {
    return $this->placeUri;
  }
  
  public function setReviewsUri($reviewsUri)
  {
    $this->reviewsUri = $reviewsUri;
  }
  
  public function getReviewsUri()
  {
    return $this->reviewsUri;
  }
  
  public function setWriteAReviewUri($writeAReviewUri)
  {
    $this->writeAReviewUri = $writeAReviewUri;
  }
  
  public function getWriteAReviewUri()
  {
    return $this->writeAReviewUri;
  }
}


class_alias(GoogleMapsPlacesV1PlaceGoogleMapsLinks::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceGoogleMapsLinks');
