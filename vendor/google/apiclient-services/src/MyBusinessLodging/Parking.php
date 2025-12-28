<?php


namespace Google\Service\MyBusinessLodging;

class Parking extends \Google\Model
{
  
  public const ELECTRIC_CAR_CHARGING_STATIONS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ELECTRIC_CAR_CHARGING_STATIONS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ELECTRIC_CAR_CHARGING_STATIONS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ELECTRIC_CAR_CHARGING_STATIONS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FREE_PARKING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FREE_PARKING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FREE_PARKING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FREE_PARKING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FREE_SELF_PARKING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FREE_SELF_PARKING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FREE_SELF_PARKING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FREE_SELF_PARKING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FREE_VALET_PARKING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FREE_VALET_PARKING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FREE_VALET_PARKING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FREE_VALET_PARKING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const PARKING_AVAILABLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const PARKING_AVAILABLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const PARKING_AVAILABLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const PARKING_AVAILABLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const SELF_PARKING_AVAILABLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const SELF_PARKING_AVAILABLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const SELF_PARKING_AVAILABLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const SELF_PARKING_AVAILABLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const VALET_PARKING_AVAILABLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const VALET_PARKING_AVAILABLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const VALET_PARKING_AVAILABLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const VALET_PARKING_AVAILABLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $electricCarChargingStations;
  
  public $electricCarChargingStationsException;
  
  public $freeParking;
  
  public $freeParkingException;
  
  public $freeSelfParking;
  
  public $freeSelfParkingException;
  
  public $freeValetParking;
  
  public $freeValetParkingException;
  
  public $parkingAvailable;
  
  public $parkingAvailableException;
  
  public $selfParkingAvailable;
  
  public $selfParkingAvailableException;
  
  public $valetParkingAvailable;
  
  public $valetParkingAvailableException;

  
  public function setElectricCarChargingStations($electricCarChargingStations)
  {
    $this->electricCarChargingStations = $electricCarChargingStations;
  }
  
  public function getElectricCarChargingStations()
  {
    return $this->electricCarChargingStations;
  }
  
  public function setElectricCarChargingStationsException($electricCarChargingStationsException)
  {
    $this->electricCarChargingStationsException = $electricCarChargingStationsException;
  }
  
  public function getElectricCarChargingStationsException()
  {
    return $this->electricCarChargingStationsException;
  }
  
  public function setFreeParking($freeParking)
  {
    $this->freeParking = $freeParking;
  }
  
  public function getFreeParking()
  {
    return $this->freeParking;
  }
  
  public function setFreeParkingException($freeParkingException)
  {
    $this->freeParkingException = $freeParkingException;
  }
  
  public function getFreeParkingException()
  {
    return $this->freeParkingException;
  }
  
  public function setFreeSelfParking($freeSelfParking)
  {
    $this->freeSelfParking = $freeSelfParking;
  }
  
  public function getFreeSelfParking()
  {
    return $this->freeSelfParking;
  }
  
  public function setFreeSelfParkingException($freeSelfParkingException)
  {
    $this->freeSelfParkingException = $freeSelfParkingException;
  }
  
  public function getFreeSelfParkingException()
  {
    return $this->freeSelfParkingException;
  }
  
  public function setFreeValetParking($freeValetParking)
  {
    $this->freeValetParking = $freeValetParking;
  }
  
  public function getFreeValetParking()
  {
    return $this->freeValetParking;
  }
  
  public function setFreeValetParkingException($freeValetParkingException)
  {
    $this->freeValetParkingException = $freeValetParkingException;
  }
  
  public function getFreeValetParkingException()
  {
    return $this->freeValetParkingException;
  }
  
  public function setParkingAvailable($parkingAvailable)
  {
    $this->parkingAvailable = $parkingAvailable;
  }
  
  public function getParkingAvailable()
  {
    return $this->parkingAvailable;
  }
  
  public function setParkingAvailableException($parkingAvailableException)
  {
    $this->parkingAvailableException = $parkingAvailableException;
  }
  
  public function getParkingAvailableException()
  {
    return $this->parkingAvailableException;
  }
  
  public function setSelfParkingAvailable($selfParkingAvailable)
  {
    $this->selfParkingAvailable = $selfParkingAvailable;
  }
  
  public function getSelfParkingAvailable()
  {
    return $this->selfParkingAvailable;
  }
  
  public function setSelfParkingAvailableException($selfParkingAvailableException)
  {
    $this->selfParkingAvailableException = $selfParkingAvailableException;
  }
  
  public function getSelfParkingAvailableException()
  {
    return $this->selfParkingAvailableException;
  }
  
  public function setValetParkingAvailable($valetParkingAvailable)
  {
    $this->valetParkingAvailable = $valetParkingAvailable;
  }
  
  public function getValetParkingAvailable()
  {
    return $this->valetParkingAvailable;
  }
  
  public function setValetParkingAvailableException($valetParkingAvailableException)
  {
    $this->valetParkingAvailableException = $valetParkingAvailableException;
  }
  
  public function getValetParkingAvailableException()
  {
    return $this->valetParkingAvailableException;
  }
}


class_alias(Parking::class, 'Google_Service_MyBusinessLodging_Parking');
