<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceOpeningHoursPeriod extends \Google\Model
{
  protected $closeType = GoogleMapsPlacesV1PlaceOpeningHoursPeriodPoint::class;
  protected $closeDataType = '';
  protected $openType = GoogleMapsPlacesV1PlaceOpeningHoursPeriodPoint::class;
  protected $openDataType = '';

  
  public function setClose(GoogleMapsPlacesV1PlaceOpeningHoursPeriodPoint $close)
  {
    $this->close = $close;
  }
  
  public function getClose()
  {
    return $this->close;
  }
  
  public function setOpen(GoogleMapsPlacesV1PlaceOpeningHoursPeriodPoint $open)
  {
    $this->open = $open;
  }
  
  public function getOpen()
  {
    return $this->open;
  }
}


class_alias(GoogleMapsPlacesV1PlaceOpeningHoursPeriod::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceOpeningHoursPeriod');
