<?php


namespace Google\Service\HomeGraphService;

class ReportStateAndNotificationRequest extends \Google\Model
{
  
  public $agentUserId;
  
  public $eventId;
  
  public $followUpToken;
  protected $payloadType = StateAndNotificationPayload::class;
  protected $payloadDataType = '';
  
  public $requestId;

  
  public function setAgentUserId($agentUserId)
  {
    $this->agentUserId = $agentUserId;
  }
  
  public function getAgentUserId()
  {
    return $this->agentUserId;
  }
  
  public function setEventId($eventId)
  {
    $this->eventId = $eventId;
  }
  
  public function getEventId()
  {
    return $this->eventId;
  }
  
  public function setFollowUpToken($followUpToken)
  {
    $this->followUpToken = $followUpToken;
  }
  
  public function getFollowUpToken()
  {
    return $this->followUpToken;
  }
  
  public function setPayload(StateAndNotificationPayload $payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(ReportStateAndNotificationRequest::class, 'Google_Service_HomeGraphService_ReportStateAndNotificationRequest');
