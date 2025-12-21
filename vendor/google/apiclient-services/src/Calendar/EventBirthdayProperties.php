<?php


namespace Google\Service\Calendar;

class EventBirthdayProperties extends \Google\Model
{
  
  public $contact;
  
  public $customTypeName;
  
  public $type;

  
  public function setContact($contact)
  {
    $this->contact = $contact;
  }
  
  public function getContact()
  {
    return $this->contact;
  }
  
  public function setCustomTypeName($customTypeName)
  {
    $this->customTypeName = $customTypeName;
  }
  
  public function getCustomTypeName()
  {
    return $this->customTypeName;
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


class_alias(EventBirthdayProperties::class, 'Google_Service_Calendar_EventBirthdayProperties');
