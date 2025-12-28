<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceConsumerAlertDetails extends \Google\Model
{
  protected $aboutLinkType = GoogleMapsPlacesV1PlaceConsumerAlertDetailsLink::class;
  protected $aboutLinkDataType = '';
  
  public $description;
  
  public $title;

  
  public function setAboutLink(GoogleMapsPlacesV1PlaceConsumerAlertDetailsLink $aboutLink)
  {
    $this->aboutLink = $aboutLink;
  }
  
  public function getAboutLink()
  {
    return $this->aboutLink;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleMapsPlacesV1PlaceConsumerAlertDetails::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceConsumerAlertDetails');
