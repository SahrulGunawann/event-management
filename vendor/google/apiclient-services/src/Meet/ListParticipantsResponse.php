<?php


namespace Google\Service\Meet;

class ListParticipantsResponse extends \Google\Collection
{
  protected $collection_key = 'participants';
  
  public $nextPageToken;
  protected $participantsType = Participant::class;
  protected $participantsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setParticipants($participants)
  {
    $this->participants = $participants;
  }
  
  public function getParticipants()
  {
    return $this->participants;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListParticipantsResponse::class, 'Google_Service_Meet_ListParticipantsResponse');
