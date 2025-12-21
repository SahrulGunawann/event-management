<?php


namespace Google\Service\Config;

class ListRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $revisionsType = Revision::class;
  protected $revisionsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRevisions($revisions)
  {
    $this->revisions = $revisions;
  }
  
  public function getRevisions()
  {
    return $this->revisions;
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


class_alias(ListRevisionsResponse::class, 'Google_Service_Config_ListRevisionsResponse');
