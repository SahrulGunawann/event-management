<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceOpeningHoursPeriodPoint extends \Google\Model
{
  protected $dateType = GoogleTypeDate::class;
  protected $dateDataType = '';
  
  public $day;
  
  public $hour;
  
  public $minute;
  
  public $truncated;

  
  public function setDate(GoogleTypeDate $date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
  }
  
  public function setHour($hour)
  {
    $this->hour = $hour;
  }
  
  public function getHour()
  {
    return $this->hour;
  }
  
  public function setMinute($minute)
  {
    $this->minute = $minute;
  }
  
  public function getMinute()
  {
    return $this->minute;
  }
  
  public function setTruncated($truncated)
  {
    $this->truncated = $truncated;
  }
  
  public function getTruncated()
  {
    return $this->truncated;
  }
}


class_alias(GoogleMapsPlacesV1PlaceOpeningHoursPeriodPoint::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceOpeningHoursPeriodPoint');
