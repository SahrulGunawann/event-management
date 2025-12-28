<?php


namespace Google\Service\Meet;

class ListParticipantSessionsResponse extends \Google\Collection
{
  protected $collection_key = 'participantSessions';
  
  public $nextPageToken;
  protected $participantSessionsType = ParticipantSession::class;
  protected $participantSessionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setParticipantSessions($participantSessions)
  {
    $this->participantSessions = $participantSessions;
  }
  
  public function getParticipantSessions()
  {
    return $this->participantSessions;
  }
}


class_alias(ListParticipantSessionsResponse::class, 'Google_Service_Meet_ListParticipantSessionsResponse');
