<?php


namespace Google\Service\Dfareporting;

class ChangeLogsListResponse extends \Google\Collection
{
  protected $collection_key = 'changeLogs';
  protected $changeLogsType = ChangeLog::class;
  protected $changeLogsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setChangeLogs($changeLogs)
  {
    $this->changeLogs = $changeLogs;
  }
  
  public function getChangeLogs()
  {
    return $this->changeLogs;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ChangeLogsListResponse::class, 'Google_Service_Dfareporting_ChangeLogsListResponse');
