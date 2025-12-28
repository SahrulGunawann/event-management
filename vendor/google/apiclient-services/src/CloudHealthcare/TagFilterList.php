<?php


namespace Google\Service\CloudHealthcare;

class TagFilterList extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $tags;

  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(TagFilterList::class, 'Google_Service_CloudHealthcare_TagFilterList');
