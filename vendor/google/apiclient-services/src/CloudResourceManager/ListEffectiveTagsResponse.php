<?php


namespace Google\Service\CloudResourceManager;

class ListEffectiveTagsResponse extends \Google\Collection
{
  protected $collection_key = 'effectiveTags';
  protected $effectiveTagsType = EffectiveTag::class;
  protected $effectiveTagsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEffectiveTags($effectiveTags)
  {
    $this->effectiveTags = $effectiveTags;
  }
  
  public function getEffectiveTags()
  {
    return $this->effectiveTags;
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


class_alias(ListEffectiveTagsResponse::class, 'Google_Service_CloudResourceManager_ListEffectiveTagsResponse');
