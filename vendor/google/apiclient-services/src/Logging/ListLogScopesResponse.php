<?php


namespace Google\Service\Logging;

class ListLogScopesResponse extends \Google\Collection
{
  protected $collection_key = 'logScopes';
  protected $logScopesType = LogScope::class;
  protected $logScopesDataType = 'array';
  
  public $nextPageToken;

  
  public function setLogScopes($logScopes)
  {
    $this->logScopes = $logScopes;
  }
  
  public function getLogScopes()
  {
    return $this->logScopes;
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


class_alias(ListLogScopesResponse::class, 'Google_Service_Logging_ListLogScopesResponse');
