<?php


namespace Google\Service\Gmail;

class WatchResponse extends \Google\Model
{
  
  public $expiration;
  
  public $historyId;

  
  public function setExpiration($expiration)
  {
    $this->expiration = $expiration;
  }
  
  public function getExpiration()
  {
    return $this->expiration;
  }
  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
  }
}


class_alias(WatchResponse::class, 'Google_Service_Gmail_WatchResponse');
