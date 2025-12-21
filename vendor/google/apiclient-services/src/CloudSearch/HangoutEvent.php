<?php


namespace Google\Service\CloudSearch;

class HangoutEvent extends \Google\Collection
{
  protected $collection_key = 'participantId';
  
  public $hangoutDurationSecs;
  
  public $mediaType;
  protected $participantIdType = StoredParticipantId::class;
  protected $participantIdDataType = 'array';
  
  public $type;

  
  public function setHangoutDurationSecs($hangoutDurationSecs)
  {
    $this->hangoutDurationSecs = $hangoutDurationSecs;
  }
  
  public function getHangoutDurationSecs()
  {
    return $this->hangoutDurationSecs;
  }
  
  public function setMediaType($mediaType)
  {
    $this->mediaType = $mediaType;
  }
  
  public function getMediaType()
  {
    return $this->mediaType;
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


class_alias(HangoutEvent::class, 'Google_Service_CloudSearch_HangoutEvent');
