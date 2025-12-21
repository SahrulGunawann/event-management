<?php


namespace Google\Service\BackupforGKE;

class ListRestoresResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $restoresType = Restore::class;
  protected $restoresDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRestores($restores)
  {
    $this->restores = $restores;
  }
  
  public function getRestores()
  {
    return $this->restores;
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


class_alias(ListRestoresResponse::class, 'Google_Service_BackupforGKE_ListRestoresResponse');
