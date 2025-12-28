<?php


namespace Google\Service\CloudSearch;

class AppsExtensionsMarkupCalendarClientActionMarkupEditAttendeesActionMarkup extends \Google\Collection
{
  protected $collection_key = 'addAttendeeEmails';
  
  public $addAttendeeEmails;

  
  public function setAddAttendeeEmails($addAttendeeEmails)
  {
    $this->addAttendeeEmails = $addAttendeeEmails;
  }
  
  public function getAddAttendeeEmails()
  {
    return $this->addAttendeeEmails;
  }
}


class_alias(AppsExtensionsMarkupCalendarClientActionMarkupEditAttendeesActionMarkup::class, 'Google_Service_CloudSearch_AppsExtensionsMarkupCalendarClientActionMarkupEditAttendeesActionMarkup');
