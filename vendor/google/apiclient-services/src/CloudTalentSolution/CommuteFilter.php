<?php


namespace Google\Service\CloudTalentSolution;

class CommuteFilter extends \Google\Model
{
  
  public const COMMUTE_METHOD_COMMUTE_METHOD_UNSPECIFIED = 'COMMUTE_METHOD_UNSPECIFIED';
  
  public const COMMUTE_METHOD_DRIVING = 'DRIVING';
  
  public const COMMUTE_METHOD_TRANSIT = 'TRANSIT';
  
  public const COMMUTE_METHOD_WALKING = 'WALKING';
  
  public const COMMUTE_METHOD_CYCLING = 'CYCLING';
  
  public const COMMUTE_METHOD_TRANSIT_ACCESSIBLE = 'TRANSIT_ACCESSIBLE';
  
  public const ROAD_TRAFFIC_ROAD_TRAFFIC_UNSPECIFIED = 'ROAD_TRAFFIC_UNSPECIFIED';
  
  public const ROAD_TRAFFIC_TRAFFIC_FREE = 'TRAFFIC_FREE';
  
  public const ROAD_TRAFFIC_BUSY_HOUR = 'BUSY_HOUR';
  
  public $allowImpreciseAddresses;
  
  public $commuteMethod;
  protected $departureTimeType = TimeOfDay::class;
  protected $departureTimeDataType = '';
  
  public $roadTraffic;
  protected $startCoordinatesType = LatLng::class;
  protected $startCoordinatesDataType = '';
  
  public $travelDuration;

  
  public function setAllowImpreciseAddresses($allowImpreciseAddresses)
  {
    $this->allowImpreciseAddresses = $allowImpreciseAddresses;
  }
  
  public function getAllowImpreciseAddresses()
  {
    return $this->allowImpreciseAddresses;
  }
  
  public function setCommuteMethod($commuteMethod)
  {
    $this->commuteMethod = $commuteMethod;
  }
  
  public function getCommuteMethod()
  {
    return $this->commuteMethod;
  }
  
  public function setDepartureTime(TimeOfDay $departureTime)
  {
    $this->departureTime = $departureTime;
  }
  
  public function getDepartureTime()
  {
    return $this->departureTime;
  }
  
  public function setRoadTraffic($roadTraffic)
  {
    $this->roadTraffic = $roadTraffic;
  }
  
  public function getRoadTraffic()
  {
    return $this->roadTraffic;
  }
  
  public function setStartCoordinates(LatLng $startCoordinates)
  {
    $this->startCoordinates = $startCoordinates;
  }
  
  public function getStartCoordinates()
  {
    return $this->startCoordinates;
  }
  
  public function setTravelDuration($travelDuration)
  {
    $this->travelDuration = $travelDuration;
  }
  
  public function getTravelDuration()
  {
    return $this->travelDuration;
  }
}


class_alias(CommuteFilter::class, 'Google_Service_CloudTalentSolution_CommuteFilter');
