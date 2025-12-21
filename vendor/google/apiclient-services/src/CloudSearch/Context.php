<?php


namespace Google\Service\CloudSearch;

class Context extends \Google\Collection
{
  protected $collection_key = 'type';
  
  public $app;
  
  public $dayOfWeek;
  
  public $endDateSec;
  
  public $endDayOffsetSec;
  
  public $locale;
  
  public $location;
  
  public $query;
  
  public $startDateSec;
  
  public $startDayOffsetSec;
  
  public $surface;
  
  public $type;

  
  public function setApp($app)
  {
    $this->app = $app;
  }
  
  public function getApp()
  {
    return $this->app;
  }
  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setEndDateSec($endDateSec)
  {
    $this->endDateSec = $endDateSec;
  }
  
  public function getEndDateSec()
  {
    return $this->endDateSec;
  }
  
  public function setEndDayOffsetSec($endDayOffsetSec)
  {
    $this->endDayOffsetSec = $endDayOffsetSec;
  }
  
  public function getEndDayOffsetSec()
  {
    return $this->endDayOffsetSec;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setStartDateSec($startDateSec)
  {
    $this->startDateSec = $startDateSec;
  }
  
  public function getStartDateSec()
  {
    return $this->startDateSec;
  }
  
  public function setStartDayOffsetSec($startDayOffsetSec)
  {
    $this->startDayOffsetSec = $startDayOffsetSec;
  }
  
  public function getStartDayOffsetSec()
  {
    return $this->startDayOffsetSec;
  }
  
  public function setSurface($surface)
  {
    $this->surface = $surface;
  }
  
  public function getSurface()
  {
    return $this->surface;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Context::class, 'Google_Service_CloudSearch_Context');
