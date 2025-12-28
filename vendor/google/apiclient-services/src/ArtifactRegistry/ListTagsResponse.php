<?php


namespace Google\Service\ArtifactRegistry;

class ListTagsResponse extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $nextPageToken;
  protected $tagsType = Tag::class;
  protected $tagsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(ListTagsResponse::class, 'Google_Service_ArtifactRegistry_ListTagsResponse');
