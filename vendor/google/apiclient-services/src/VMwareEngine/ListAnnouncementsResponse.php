<?php


namespace Google\Service\VMwareEngine;

class ListAnnouncementsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $announcementsType = Announcement::class;
  protected $announcementsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAnnouncements($announcements)
  {
    $this->announcements = $announcements;
  }
  
  public function getAnnouncements()
  {
    return $this->announcements;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListAnnouncementsResponse::class, 'Google_Service_VMwareEngine_ListAnnouncementsResponse');
