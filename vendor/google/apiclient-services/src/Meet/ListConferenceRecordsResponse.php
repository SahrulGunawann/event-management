<?php


namespace Google\Service\Meet;

class ListConferenceRecordsResponse extends \Google\Collection
{
  protected $collection_key = 'conferenceRecords';
  protected $conferenceRecordsType = ConferenceRecord::class;
  protected $conferenceRecordsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConferenceRecords($conferenceRecords)
  {
    $this->conferenceRecords = $conferenceRecords;
  }
  
  public function getConferenceRecords()
  {
    return $this->conferenceRecords;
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


class_alias(ListConferenceRecordsResponse::class, 'Google_Service_Meet_ListConferenceRecordsResponse');
