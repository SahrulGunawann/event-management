<?php


namespace Google\Service\Calendar;

class EventOutOfOfficeProperties extends \Google\Model
{
  
  public $autoDeclineMode;
  
  public $declineMessage;

  
  public function setAutoDeclineMode($autoDeclineMode)
  {
    $this->autoDeclineMode = $autoDeclineMode;
  }
  
  public function getAutoDeclineMode()
  {
    return $this->autoDeclineMode;
  }
  
  public function setDeclineMessage($declineMessage)
  {
    $this->declineMessage = $declineMessage;
  }
  
  public function getDeclineMessage()
  {
    return $this->declineMessage;
  }
}


class_alias(EventOutOfOfficeProperties::class, 'Google_Service_Calendar_EventOutOfOfficeProperties');
