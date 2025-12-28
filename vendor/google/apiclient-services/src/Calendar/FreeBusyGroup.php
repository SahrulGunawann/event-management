<?php


namespace Google\Service\Calendar;

class FreeBusyGroup extends \Google\Collection
{
  protected $collection_key = 'errors';
  
  public $calendars;
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';

  
  public function setCalendars($calendars)
  {
    $this->calendars = $calendars;
  }
  
  public function getCalendars()
  {
    return $this->calendars;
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


class_alias(FreeBusyGroup::class, 'Google_Service_Calendar_FreeBusyGroup');
