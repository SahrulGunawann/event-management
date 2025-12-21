<?php


namespace Google\Service\Meet;

class Space extends \Google\Model
{
  protected $activeConferenceType = ActiveConference::class;
  protected $activeConferenceDataType = '';
  protected $configType = SpaceConfig::class;
  protected $configDataType = '';
  
  public $meetingCode;
  
  public $meetingUri;
  
  public $name;

  
  public function setActiveConference(ActiveConference $activeConference)
  {
    $this->activeConference = $activeConference;
  }
  
  public function getActiveConference()
  {
    return $this->activeConference;
  }
  
  public function setConfig(SpaceConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setMeetingCode($meetingCode)
  {
    $this->meetingCode = $meetingCode;
  }
  
  public function getMeetingCode()
  {
    return $this->meetingCode;
  }
  
  public function setMeetingUri($meetingUri)
  {
    $this->meetingUri = $meetingUri;
  }
  
  public function getMeetingUri()
  {
    return $this->meetingUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Space::class, 'Google_Service_Meet_Space');
