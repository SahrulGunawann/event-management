<?php


namespace Google\Service\SecurityPosture;

class ListPostureRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'revisions';
  
  public $nextPageToken;
  protected $revisionsType = Posture::class;
  protected $revisionsDataType = 'array';

  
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
}


class_alias(ListPostureRevisionsResponse::class, 'Google_Service_SecurityPosture_ListPostureRevisionsResponse');
