<?php


namespace Google\Service\Calendar;

class ConferenceRequestStatus extends \Google\Model
{
  
  public $statusCode;

  
  public function setStatusCode($statusCode)
  {
    $this->statusCode = $statusCode;
  }
  
  public function getStatusCode()
  {
    return $this->statusCode;
  }
}


class_alias(ConferenceRequestStatus::class, 'Google_Service_Calendar_ConferenceRequestStatus');
