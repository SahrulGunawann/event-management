<?php


namespace Google\Service\CloudSearch;

class MembershipChangeEvent extends \Google\Collection
{
  protected $collection_key = 'participantId';
  
  public $leaveReason;
  protected $participantIdType = StoredParticipantId::class;
  protected $participantIdDataType = 'array';
  
  public $type;

  
  public function setLeaveReason($leaveReason)
  {
    $this->leaveReason = $leaveReason;
  }
  
  public function getLeaveReason()
  {
    return $this->leaveReason;
  }
  
  public function setParticipantId($participantId)
  {
    $this->participantId = $participantId;
  }
  
  public function getParticipantId()
  {
    return $this->participantId;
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


class_alias(MembershipChangeEvent::class, 'Google_Service_CloudSearch_MembershipChangeEvent');
