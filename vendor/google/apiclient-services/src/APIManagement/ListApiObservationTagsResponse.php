<?php


namespace Google\Service\APIManagement;

class ListApiObservationTagsResponse extends \Google\Collection
{
  protected $collection_key = 'apiObservationTags';
  
  public $apiObservationTags;
  
  public $nextPageToken;

  
  public function setApiObservationTags($apiObservationTags)
  {
    $this->apiObservationTags = $apiObservationTags;
  }
  
  public function getApiObservationTags()
  {
    return $this->apiObservationTags;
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


class_alias(ListApiObservationTagsResponse::class, 'Google_Service_APIManagement_ListApiObservationTagsResponse');
