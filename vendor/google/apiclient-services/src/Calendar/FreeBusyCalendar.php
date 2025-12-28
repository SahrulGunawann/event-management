<?php


namespace Google\Service\Calendar;

class FreeBusyCalendar extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $busyType = TimePeriod::class;
  protected $busyDataType = 'array';
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';

  
  public function setBusy($busy)
  {
    $this->busy = $busy;
  }
  
  public function getBusy()
  {
    return $this->busy;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(FreeBusyCalendar::class, 'Google_Service_Calendar_FreeBusyCalendar');
