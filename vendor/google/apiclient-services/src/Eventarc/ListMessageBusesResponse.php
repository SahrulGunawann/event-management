<?php


namespace Google\Service\Eventarc;

class ListMessageBusesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $messageBusesType = MessageBus::class;
  protected $messageBusesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMessageBuses($messageBuses)
  {
    $this->messageBuses = $messageBuses;
  }
  
  public function getMessageBuses()
  {
    return $this->messageBuses;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListMessageBusesResponse::class, 'Google_Service_Eventarc_ListMessageBusesResponse');
