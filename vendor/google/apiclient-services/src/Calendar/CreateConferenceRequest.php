<?php


namespace Google\Service\Calendar;

class CreateConferenceRequest extends \Google\Model
{
  protected $conferenceSolutionKeyType = ConferenceSolutionKey::class;
  protected $conferenceSolutionKeyDataType = '';
  
  public $requestId;
  protected $statusType = ConferenceRequestStatus::class;
  protected $statusDataType = '';

  
  public function setConferenceSolutionKey(ConferenceSolutionKey $conferenceSolutionKey)
  {
    $this->conferenceSolutionKey = $conferenceSolutionKey;
  }
  
  public function getConferenceSolutionKey()
  {
    return $this->conferenceSolutionKey;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setStatus(ConferenceRequestStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(CreateConferenceRequest::class, 'Google_Service_Calendar_CreateConferenceRequest');
