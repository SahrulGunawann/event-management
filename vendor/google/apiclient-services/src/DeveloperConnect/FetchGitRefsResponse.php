<?php


namespace Google\Service\DeveloperConnect;

class FetchGitRefsResponse extends \Google\Collection
{
  protected $collection_key = 'refNames';
  
  public $nextPageToken;
  
  public $refNames;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRefNames($refNames)
  {
    $this->refNames = $refNames;
  }
  
  public function getRefNames()
  {
    return $this->refNames;
  }
}


class_alias(FetchGitRefsResponse::class, 'Google_Service_DeveloperConnect_FetchGitRefsResponse');
