<?php


namespace Google\Service\TagManager;

class ListEnvironmentsResponse extends \Google\Collection
{
  protected $collection_key = 'environment';
  protected $environmentType = Environment::class;
  protected $environmentDataType = 'array';
  
  public $nextPageToken;

  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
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


class_alias(ListEnvironmentsResponse::class, 'Google_Service_TagManager_ListEnvironmentsResponse');
