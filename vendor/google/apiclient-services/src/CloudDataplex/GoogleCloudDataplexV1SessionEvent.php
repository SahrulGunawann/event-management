<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1SessionEvent extends \Google\Model
{
  
  public const TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const TYPE_START = 'START';
  
  public const TYPE_STOP = 'STOP';
  
  public const TYPE_QUERY = 'QUERY';
  
  public const TYPE_CREATE = 'CREATE';
  
  public $eventSucceeded;
  
  public $fastStartupEnabled;
  
  public $message;
  protected $queryType = GoogleCloudDataplexV1SessionEventQueryDetail::class;
  protected $queryDataType = '';
  
  public $sessionId;
  
  public $type;
  
  public $unassignedDuration;
  
  public $userId;

  
  public function setEventSucceeded($eventSucceeded)
  {
    $this->eventSucceeded = $eventSucceeded;
  }
  
  public function getEventSucceeded()
  {
    return $this->eventSucceeded;
  }
  
  public function setFastStartupEnabled($fastStartupEnabled)
  {
    $this->fastStartupEnabled = $fastStartupEnabled;
  }
  
  public function getFastStartupEnabled()
  {
    return $this->fastStartupEnabled;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setQuery(GoogleCloudDataplexV1SessionEventQueryDetail $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUnassignedDuration($unassignedDuration)
  {
    $this->unassignedDuration = $unassignedDuration;
  }
  
  public function getUnassignedDuration()
  {
    return $this->unassignedDuration;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleCloudDataplexV1SessionEvent::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1SessionEvent');
