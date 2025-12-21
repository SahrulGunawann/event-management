<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceOpeningHoursSpecialDay extends \Google\Model
{
  protected $dateType = GoogleTypeDate::class;
  protected $dateDataType = '';

  
  public function setDate(GoogleTypeDate $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
}


class_alias(GoogleMapsPlacesV1PlaceOpeningHoursSpecialDay::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceOpeningHoursSpecialDay');
