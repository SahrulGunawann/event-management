<?php


namespace Google\Service\MyBusinessLodging;

class Business extends \Google\Model
{
  
  public const BUSINESS_CENTER_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BUSINESS_CENTER_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BUSINESS_CENTER_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BUSINESS_CENTER_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const MEETING_ROOMS_COUNT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const MEETING_ROOMS_COUNT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const MEETING_ROOMS_COUNT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const MEETING_ROOMS_COUNT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const MEETING_ROOMS_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const MEETING_ROOMS_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const MEETING_ROOMS_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const MEETING_ROOMS_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $businessCenter;
  
  public $businessCenterException;
  
  public $meetingRooms;
  
  public $meetingRoomsCount;
  
  public $meetingRoomsCountException;
  
  public $meetingRoomsException;

  
  public function setBusinessCenter($businessCenter)
  {
    $this->businessCenter = $businessCenter;
  }
  
  public function getBusinessCenter()
  {
    return $this->businessCenter;
  }
  
  public function setBusinessCenterException($businessCenterException)
  {
    $this->businessCenterException = $businessCenterException;
  }
  
  public function getBusinessCenterException()
  {
    return $this->businessCenterException;
  }
  
  public function setMeetingRooms($meetingRooms)
  {
    $this->meetingRooms = $meetingRooms;
  }
  
  public function getMeetingRooms()
  {
    return $this->meetingRooms;
  }
  
  public function setMeetingRoomsCount($meetingRoomsCount)
  {
    $this->meetingRoomsCount = $meetingRoomsCount;
  }
  
  public function getMeetingRoomsCount()
  {
    return $this->meetingRoomsCount;
  }
  
  public function setMeetingRoomsCountException($meetingRoomsCountException)
  {
    $this->meetingRoomsCountException = $meetingRoomsCountException;
  }
  
  public function getMeetingRoomsCountException()
  {
    return $this->meetingRoomsCountException;
  }
  
  public function setMeetingRoomsException($meetingRoomsException)
  {
    $this->meetingRoomsException = $meetingRoomsException;
  }
  
  public function getMeetingRoomsException()
  {
    return $this->meetingRoomsException;
  }
}


class_alias(Business::class, 'Google_Service_MyBusinessLodging_Business');
