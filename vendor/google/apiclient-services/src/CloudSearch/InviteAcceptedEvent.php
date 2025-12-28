<?php


namespace Google\Service\CloudSearch;

class InviteAcceptedEvent extends \Google\Collection
{
  protected $collection_key = 'participantId';
  protected $participantIdType = StoredParticipantId::class;
  protected $participantIdDataType = 'array';

  
  public function setParticipantId($participantId)
  {
    $this->participantId = $participantId;
  }
  
  public function getParticipantId()
  {
    return $this->participantId;
  }
}


class_alias(InviteAcceptedEvent::class, 'Google_Service_CloudSearch_InviteAcceptedEvent');
