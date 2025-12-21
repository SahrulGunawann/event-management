<?php


namespace Google\Service\CloudIAP;

class TagsFullStateForChildResource extends \Google\Model
{
  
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


class_alias(TagsFullStateForChildResource::class, 'Google_Service_CloudIAP_TagsFullStateForChildResource');
