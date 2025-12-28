<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1References extends \Google\Collection
{
  protected $collection_key = 'reviews';
  
  public $places;
  protected $reviewsType = GoogleMapsPlacesV1Review::class;
  protected $reviewsDataType = 'array';

  
  public function setPlaces($places)
  {
    $this->places = $places;
  }
  
  public function getPlaces()
  {
    return $this->places;
  }
  
  public function setReviews($reviews)
  {
    $this->reviews = $reviews;
  }
  
  public function getReviews()
  {
    return $this->reviews;
  }
}


class_alias(GoogleMapsPlacesV1References::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1References');
