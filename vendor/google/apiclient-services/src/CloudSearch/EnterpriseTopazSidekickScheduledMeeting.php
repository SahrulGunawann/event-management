<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickScheduledMeeting extends \Google\Model
{
  
  public $meetingLocation;
  protected $meetingTimeType = EnterpriseTopazSidekickTimeSlot::class;
  protected $meetingTimeDataType = '';
  
  public $meetingTitle;

  
  public function setMeetingLocation($meetingLocation)
  {
    $this->meetingLocation = $meetingLocation;
  }
  
  public function getMeetingLocation()
  {
    return $this->meetingLocation;
  }
  
  public function setMeetingTime(EnterpriseTopazSidekickTimeSlot $meetingTime)
  {
    $this->meetingTime = $meetingTime;
  }
  
  public function getMeetingTime()
  {
    return $this->meetingTime;
  }
  
  public function setMeetingTitle($meetingTitle)
  {
    $this->meetingTitle = $meetingTitle;
  }
  
  public function getMeetingTitle()
  {
    return $this->meetingTitle;
  }
}


class_alias(EnterpriseTopazSidekickScheduledMeeting::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickScheduledMeeting');
