<?php


namespace Google\Service\Logging;

class ListSinksResponse extends \Google\Collection
{
  protected $collection_key = 'sinks';
  
  public $nextPageToken;
  protected $sinksType = LogSink::class;
  protected $sinksDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSinks($sinks)
  {
    $this->sinks = $sinks;
  }
  
  public function getSinks()
  {
    return $this->sinks;
  }
}


class_alias(ListSinksResponse::class, 'Google_Service_Logging_ListSinksResponse');
