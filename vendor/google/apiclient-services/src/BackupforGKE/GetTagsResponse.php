<?php


namespace Google\Service\BackupforGKE;

class GetTagsResponse extends \Google\Model
{
  
  public $etag;
  
  public $name;
  
  public $tags;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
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
}


class_alias(GetTagsResponse::class, 'Google_Service_BackupforGKE_GetTagsResponse');
