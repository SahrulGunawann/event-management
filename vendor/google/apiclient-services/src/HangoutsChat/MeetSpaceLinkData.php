<?php


namespace Google\Service\HangoutsChat;

class MeetSpaceLinkData extends \Google\Model
{
  
  public const HUDDLE_STATUS_HUDDLE_STATUS_UNSPECIFIED = 'HUDDLE_STATUS_UNSPECIFIED';
  
  public const HUDDLE_STATUS_STARTED = 'STARTED';
  
  public const HUDDLE_STATUS_ENDED = 'ENDED';
  
  public const HUDDLE_STATUS_MISSED = 'MISSED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_MEETING = 'MEETING';
  
  public const TYPE_HUDDLE = 'HUDDLE';
  
  public $huddleStatus;
  
  public $meetingCode;
  
  public $type;

  
  public function setHuddleStatus($huddleStatus)
  {
    $this->huddleStatus = $huddleStatus;
  }
  
  public function getHuddleStatus()
  {
    return $this->huddleStatus;
  }
  
  public function setMeetingCode($meetingCode)
  {
    $this->meetingCode = $meetingCode;
  }
  
  public function getMeetingCode()
  {
    return $this->meetingCode;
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


class_alias(MeetSpaceLinkData::class, 'Google_Service_HangoutsChat_MeetSpaceLinkData');
