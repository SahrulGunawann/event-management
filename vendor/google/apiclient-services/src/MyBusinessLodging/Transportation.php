<?php


namespace Google\Service\MyBusinessLodging;

class Transportation extends \Google\Model
{
  
  public const AIRPORT_SHUTTLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const AIRPORT_SHUTTLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const AIRPORT_SHUTTLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const AIRPORT_SHUTTLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const CAR_RENTAL_ON_PROPERTY_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CAR_RENTAL_ON_PROPERTY_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CAR_RENTAL_ON_PROPERTY_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CAR_RENTAL_ON_PROPERTY_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FREE_AIRPORT_SHUTTLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FREE_AIRPORT_SHUTTLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FREE_AIRPORT_SHUTTLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FREE_AIRPORT_SHUTTLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FREE_PRIVATE_CAR_SERVICE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FREE_PRIVATE_CAR_SERVICE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FREE_PRIVATE_CAR_SERVICE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FREE_PRIVATE_CAR_SERVICE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const LOCAL_SHUTTLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const LOCAL_SHUTTLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const LOCAL_SHUTTLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const LOCAL_SHUTTLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const PRIVATE_CAR_SERVICE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const PRIVATE_CAR_SERVICE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const PRIVATE_CAR_SERVICE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const PRIVATE_CAR_SERVICE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const TRANSFER_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const TRANSFER_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const TRANSFER_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const TRANSFER_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $airportShuttle;
  
  public $airportShuttleException;
  
  public $carRentalOnProperty;
  
  public $carRentalOnPropertyException;
  
  public $freeAirportShuttle;
  
  public $freeAirportShuttleException;
  
  public $freePrivateCarService;
  
  public $freePrivateCarServiceException;
  
  public $localShuttle;
  
  public $localShuttleException;
  
  public $privateCarService;
  
  public $privateCarServiceException;
  
  public $transfer;
  
  public $transferException;

  
  public function setAirportShuttle($airportShuttle)
  {
    $this->airportShuttle = $airportShuttle;
  }
  
  public function getAirportShuttle()
  {
    return $this->airportShuttle;
  }
  
  public function setAirportShuttleException($airportShuttleException)
  {
    $this->airportShuttleException = $airportShuttleException;
  }
  
  public function getAirportShuttleException()
  {
    return $this->airportShuttleException;
  }
  
  public function setCarRentalOnProperty($carRentalOnProperty)
  {
    $this->carRentalOnProperty = $carRentalOnProperty;
  }
  
  public function getCarRentalOnProperty()
  {
    return $this->carRentalOnProperty;
  }
  
  public function setCarRentalOnPropertyException($carRentalOnPropertyException)
  {
    $this->carRentalOnPropertyException = $carRentalOnPropertyException;
  }
  
  public function getCarRentalOnPropertyException()
  {
    return $this->carRentalOnPropertyException;
  }
  
  public function setFreeAirportShuttle($freeAirportShuttle)
  {
    $this->freeAirportShuttle = $freeAirportShuttle;
  }
  
  public function getFreeAirportShuttle()
  {
    return $this->freeAirportShuttle;
  }
  
  public function setFreeAirportShuttleException($freeAirportShuttleException)
  {
    $this->freeAirportShuttleException = $freeAirportShuttleException;
  }
  
  public function getFreeAirportShuttleException()
  {
    return $this->freeAirportShuttleException;
  }
  
  public function setFreePrivateCarService($freePrivateCarService)
  {
    $this->freePrivateCarService = $freePrivateCarService;
  }
  
  public function getFreePrivateCarService()
  {
    return $this->freePrivateCarService;
  }
  
  public function setFreePrivateCarServiceException($freePrivateCarServiceException)
  {
    $this->freePrivateCarServiceException = $freePrivateCarServiceException;
  }
  
  public function getFreePrivateCarServiceException()
  {
    return $this->freePrivateCarServiceException;
  }
  
  public function setLocalShuttle($localShuttle)
  {
    $this->localShuttle = $localShuttle;
  }
  
  public function getLocalShuttle()
  {
    return $this->localShuttle;
  }
  
  public function setLocalShuttleException($localShuttleException)
  {
    $this->localShuttleException = $localShuttleException;
  }
  
  public function getLocalShuttleException()
  {
    return $this->localShuttleException;
  }
  
  public function setPrivateCarService($privateCarService)
  {
    $this->privateCarService = $privateCarService;
  }
  
  public function getPrivateCarService()
  {
    return $this->privateCarService;
  }
  
  public function setPrivateCarServiceException($privateCarServiceException)
  {
    $this->privateCarServiceException = $privateCarServiceException;
  }
  
  public function getPrivateCarServiceException()
  {
    return $this->privateCarServiceException;
  }
  
  public function setTransfer($transfer)
  {
    $this->transfer = $transfer;
  }
  
  public function getTransfer()
  {
    return $this->transfer;
  }
  
  public function setTransferException($transferException)
  {
    $this->transferException = $transferException;
  }
  
  public function getTransferException()
  {
    return $this->transferException;
  }
}


class_alias(Transportation::class, 'Google_Service_MyBusinessLodging_Transportation');
