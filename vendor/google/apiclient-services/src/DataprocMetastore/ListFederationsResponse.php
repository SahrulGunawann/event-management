<?php


namespace Google\Service\DataprocMetastore;

class ListFederationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $federationsType = Federation::class;
  protected $federationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setFederations($federations)
  {
    $this->federations = $federations;
  }
  
  public function getFederations()
  {
    return $this->federations;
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


class_alias(ListFederationsResponse::class, 'Google_Service_DataprocMetastore_ListFederationsResponse');
