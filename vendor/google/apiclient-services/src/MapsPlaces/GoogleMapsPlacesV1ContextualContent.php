<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1ContextualContent extends \Google\Collection
{
  protected $collection_key = 'reviews';
  protected $justificationsType = GoogleMapsPlacesV1ContextualContentJustification::class;
  protected $justificationsDataType = 'array';
  protected $photosType = GoogleMapsPlacesV1Photo::class;
  protected $photosDataType = 'array';
  protected $reviewsType = GoogleMapsPlacesV1Review::class;
  protected $reviewsDataType = 'array';

  
  public function setJustifications($justifications)
  {
    $this->justifications = $justifications;
  }
  
  public function getJustifications()
  {
    return $this->justifications;
  }
  
  public function setPhotos($photos)
  {
    $this->photos = $photos;
  }
  
  public function getPhotos()
  {
    return $this->photos;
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


class_alias(GoogleMapsPlacesV1ContextualContent::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1ContextualContent');
