<?php


namespace Google\Service\CloudSearch;

class AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupEntryPointMarkup extends \Google\Collection
{
  protected $collection_key = 'features';
  
  public $accessCode;
  
  public $features;
  
  public $label;
  
  public $meetingCode;
  
  public $passcode;
  
  public $password;
  
  public $pin;
  
  public $regionCode;
  
  public $type;
  
  public $uri;

  
  public function setAccessCode($accessCode)
  {
    $this->accessCode = $accessCode;
  }
  
  public function getAccessCode()
  {
    return $this->accessCode;
  }
  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setMeetingCode($meetingCode)
  {
    $this->meetingCode = $meetingCode;
  }
  
  public function getMeetingCode()
  {
    return $this->meetingCode;
  }
  
  public function setPasscode($passcode)
  {
    $this->passcode = $passcode;
  }
  
  public function getPasscode()
  {
    return $this->passcode;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setPin($pin)
  {
    $this->pin = $pin;
  }
  
  public function getPin()
  {
    return $this->pin;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupEntryPointMarkup::class, 'Google_Service_CloudSearch_AppsExtensionsMarkupCalendarClientActionMarkupConferenceDataMarkupEntryPointMarkup');
