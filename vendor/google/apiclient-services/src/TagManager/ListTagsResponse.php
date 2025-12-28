<?php


namespace Google\Service\TagManager;

class ListTagsResponse extends \Google\Collection
{
  protected $collection_key = 'tag';
  
  public $nextPageToken;
  protected $tagType = Tag::class;
  protected $tagDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(ListTagsResponse::class, 'Google_Service_TagManager_ListTagsResponse');
