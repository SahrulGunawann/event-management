<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class SetTagsRequest extends \Google\Model
{
  
  public $name;
  
  public $requestId;
  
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
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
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


class_alias(SetTagsRequest::class, 'Google_Service_CloudMemorystoreforMemcached_SetTagsRequest');
