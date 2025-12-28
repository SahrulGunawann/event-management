<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ListRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'revisions';
  
  public $nextPageToken;
  protected $revisionsType = GoogleCloudRunV2Revision::class;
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


class_alias(GoogleCloudRunV2ListRevisionsResponse::class, 'Google_Service_CloudRun_GoogleCloudRunV2ListRevisionsResponse');
