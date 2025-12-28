<?php


namespace Google\Service\HangoutsChat;

class RichLinkMetadata extends \Google\Model
{
  
  public const RICH_LINK_TYPE_RICH_LINK_TYPE_UNSPECIFIED = 'RICH_LINK_TYPE_UNSPECIFIED';
  
  public const RICH_LINK_TYPE_DRIVE_FILE = 'DRIVE_FILE';
  
  public const RICH_LINK_TYPE_CHAT_SPACE = 'CHAT_SPACE';
  
  public const RICH_LINK_TYPE_GMAIL_MESSAGE = 'GMAIL_MESSAGE';
  
  public const RICH_LINK_TYPE_MEET_SPACE = 'MEET_SPACE';
  
  public const RICH_LINK_TYPE_CALENDAR_EVENT = 'CALENDAR_EVENT';
  protected $calendarEventLinkDataType = CalendarEventLinkData::class;
  protected $calendarEventLinkDataDataType = '';
  protected $chatSpaceLinkDataType = ChatSpaceLinkData::class;
  protected $chatSpaceLinkDataDataType = '';
  protected $driveLinkDataType = DriveLinkData::class;
  protected $driveLinkDataDataType = '';
  protected $meetSpaceLinkDataType = MeetSpaceLinkData::class;
  protected $meetSpaceLinkDataDataType = '';
  
  public $richLinkType;
  
  public $uri;

  
  public function setCalendarEventLinkData(CalendarEventLinkData $calendarEventLinkData)
  {
    $this->calendarEventLinkData = $calendarEventLinkData;
  }
  
  public function getCalendarEventLinkData()
  {
    return $this->calendarEventLinkData;
  }
  
  public function setChatSpaceLinkData(ChatSpaceLinkData $chatSpaceLinkData)
  {
    $this->chatSpaceLinkData = $chatSpaceLinkData;
  }
  
  public function getChatSpaceLinkData()
  {
    return $this->chatSpaceLinkData;
  }
  
  public function setDriveLinkData(DriveLinkData $driveLinkData)
  {
    $this->driveLinkData = $driveLinkData;
  }
  
  public function getDriveLinkData()
  {
    return $this->driveLinkData;
  }
  
  public function setMeetSpaceLinkData(MeetSpaceLinkData $meetSpaceLinkData)
  {
    $this->meetSpaceLinkData = $meetSpaceLinkData;
  }
  
  public function getMeetSpaceLinkData()
  {
    return $this->meetSpaceLinkData;
  }
  
  public function setRichLinkType($richLinkType)
  {
    $this->richLinkType = $richLinkType;
  }
  
  public function getRichLinkType()
  {
    return $this->richLinkType;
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


class_alias(RichLinkMetadata::class, 'Google_Service_HangoutsChat_RichLinkMetadata');
