<?php


namespace Google\Service\CloudResourceManager;

class ListTagKeysResponse extends \Google\Collection
{
  protected $collection_key = 'tagKeys';
  
  public $nextPageToken;
  protected $tagKeysType = TagKey::class;
  protected $tagKeysDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTagKeys($tagKeys)
  {
    $this->tagKeys = $tagKeys;
  }
  
  public function getTagKeys()
  {
    return $this->tagKeys;
  }
}


class_alias(ListTagKeysResponse::class, 'Google_Service_CloudResourceManager_ListTagKeysResponse');
