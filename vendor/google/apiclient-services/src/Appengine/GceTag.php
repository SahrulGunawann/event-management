<?php


namespace Google\Service\Appengine;

class GceTag extends \Google\Collection
{
  protected $collection_key = 'parent';
  
  public $parent;
  
  public $tag;

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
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


class_alias(GceTag::class, 'Google_Service_Appengine_GceTag');
