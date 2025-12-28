<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickMeetingNotesCardProto extends \Google\Model
{
  protected $eventType = EnterpriseTopazSidekickAgendaEntry::class;
  protected $eventDataType = '';
  
  public $fileId;
  
  public $title;
  
  public $url;

  
  public function setEvent(EnterpriseTopazSidekickAgendaEntry $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setFileId($fileId)
  {
    $this->fileId = $fileId;
  }
  
  public function getFileId()
  {
    return $this->fileId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(EnterpriseTopazSidekickMeetingNotesCardProto::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickMeetingNotesCardProto');
