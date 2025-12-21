<?php


namespace Google\Service\TagManager;

class RevertTagResponse extends \Google\Model
{
  protected $tagType = Tag::class;
  protected $tagDataType = '';

  
  public function setTag(Tag $tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(RevertTagResponse::class, 'Google_Service_TagManager_RevertTagResponse');
