<?php


namespace Google\Service\CloudResourceManager;

class ListTagHoldsResponse extends \Google\Collection
{
  protected $collection_key = 'tagHolds';
  
  public $nextPageToken;
  protected $tagHoldsType = TagHold::class;
  protected $tagHoldsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTagHolds($tagHolds)
  {
    $this->tagHolds = $tagHolds;
  }
  
  public function getTagHolds()
  {
    return $this->tagHolds;
  }
}


class_alias(ListTagHoldsResponse::class, 'Google_Service_CloudResourceManager_ListTagHoldsResponse');
