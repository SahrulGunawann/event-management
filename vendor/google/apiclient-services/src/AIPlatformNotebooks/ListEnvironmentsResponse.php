<?php


namespace Google\Service\AIPlatformNotebooks;

class ListEnvironmentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $environmentsType = Environment::class;
  protected $environmentsDataType = 'array';
  public $environments = [];
  
  public $nextPageToken;
  
  public $unreachable = [];

  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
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


class_alias(ListEnvironmentsResponse::class, 'Google_Service_AIPlatformNotebooks_ListEnvironmentsResponse');
