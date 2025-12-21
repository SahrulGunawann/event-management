<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceConsumerAlert extends \Google\Model
{
  protected $detailsType = GoogleMapsPlacesV1PlaceConsumerAlertDetails::class;
  protected $detailsDataType = '';
  
  public $languageCode;
  
  public $overview;

  
  public function setDetails(GoogleMapsPlacesV1PlaceConsumerAlertDetails $details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setOverview($overview)
  {
    $this->overview = $overview;
  }
  
  public function getOverview()
  {
    return $this->overview;
  }
}


class_alias(GoogleMapsPlacesV1PlaceConsumerAlert::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceConsumerAlert');
