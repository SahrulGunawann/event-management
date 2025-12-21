<?php


namespace Google\Service\MyBusinessLodging;

class Housekeeping extends \Google\Model
{
  
  public const DAILY_HOUSEKEEPING_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const DAILY_HOUSEKEEPING_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const DAILY_HOUSEKEEPING_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const DAILY_HOUSEKEEPING_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const HOUSEKEEPING_AVAILABLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const HOUSEKEEPING_AVAILABLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const HOUSEKEEPING_AVAILABLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const HOUSEKEEPING_AVAILABLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const TURNDOWN_SERVICE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const TURNDOWN_SERVICE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const TURNDOWN_SERVICE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const TURNDOWN_SERVICE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $dailyHousekeeping;
  
  public $dailyHousekeepingException;
  
  public $housekeepingAvailable;
  
  public $housekeepingAvailableException;
  
  public $turndownService;
  
  public $turndownServiceException;

  
  public function setDailyHousekeeping($dailyHousekeeping)
  {
    $this->dailyHousekeeping = $dailyHousekeeping;
  }
  
  public function getDailyHousekeeping()
  {
    return $this->dailyHousekeeping;
  }
  
  public function setDailyHousekeepingException($dailyHousekeepingException)
  {
    $this->dailyHousekeepingException = $dailyHousekeepingException;
  }
  
  public function getDailyHousekeepingException()
  {
    return $this->dailyHousekeepingException;
  }
  
  public function setHousekeepingAvailable($housekeepingAvailable)
  {
    $this->housekeepingAvailable = $housekeepingAvailable;
  }
  
  public function getHousekeepingAvailable()
  {
    return $this->housekeepingAvailable;
  }
  
  public function setHousekeepingAvailableException($housekeepingAvailableException)
  {
    $this->housekeepingAvailableException = $housekeepingAvailableException;
  }
  
  public function getHousekeepingAvailableException()
  {
    return $this->housekeepingAvailableException;
  }
  
  public function setTurndownService($turndownService)
  {
    $this->turndownService = $turndownService;
  }
  
  public function getTurndownService()
  {
    return $this->turndownService;
  }
  
  public function setTurndownServiceException($turndownServiceException)
  {
    $this->turndownServiceException = $turndownServiceException;
  }
  
  public function getTurndownServiceException()
  {
    return $this->turndownServiceException;
  }
}


class_alias(Housekeeping::class, 'Google_Service_MyBusinessLodging_Housekeeping');
