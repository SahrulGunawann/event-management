<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class GetTagsResponse extends \Google\Model
{
  
  public $name;
  
  public $tags;
  
  public $tagsEtag;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTagsEtag($tagsEtag)
  {
    $this->tagsEtag = $tagsEtag;
  }
  
  public function getTagsEtag()
  {
    return $this->tagsEtag;
  }
}


class_alias(GetTagsResponse::class, 'Google_Service_CloudMemorystoreforMemcached_GetTagsResponse');
