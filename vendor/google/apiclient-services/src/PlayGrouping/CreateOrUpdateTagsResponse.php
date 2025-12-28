<?php


namespace Google\Service\PlayGrouping;

class CreateOrUpdateTagsResponse extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $tagsType = Tag::class;
  protected $tagsDataType = 'array';

  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(CreateOrUpdateTagsResponse::class, 'Google_Service_PlayGrouping_CreateOrUpdateTagsResponse');
