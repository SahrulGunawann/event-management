<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedMeetMetadata extends \Google\Model
{
  
  public $meetingCode;
  
  public $meetingType;
  
  public $meetingUrl;

  
  public function setMeetingCode($meetingCode)
  {
    $this->meetingCode = $meetingCode;
  }
  
  public function getMeetingCode()
  {
    return $this->meetingCode;
  }
  
  public function setMeetingType($meetingType)
  {
    $this->meetingType = $meetingType;
  }
  
  public function getMeetingType()
  {
    return $this->meetingType;
  }
  
  public function setMeetingUrl($meetingUrl)
  {
    $this->meetingUrl = $meetingUrl;
  }
  
  public function getMeetingUrl()
  {
    return $this->meetingUrl;
  }
}


class_alias(AppsDynamiteSharedMeetMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteSharedMeetMetadata');
