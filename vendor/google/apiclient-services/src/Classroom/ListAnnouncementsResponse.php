<?php


namespace Google\Service\Classroom;

class ListAnnouncementsResponse extends \Google\Collection
{
  protected $collection_key = 'announcements';
  protected $announcementsType = Announcement::class;
  protected $announcementsDataType = 'array';
  
  public $nextPageToken;

  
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
}


class_alias(ListAnnouncementsResponse::class, 'Google_Service_Classroom_ListAnnouncementsResponse');
