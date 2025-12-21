<?php


namespace Google\Service\Slides;

class Group extends \Google\Collection
{
  protected $collection_key = 'children';
  protected $childrenType = PageElement::class;
  protected $childrenDataType = 'array';

  
  public function setChildren($children)
  {
    $this->children = $children;
  }
  
  public function getChildren()
  {
    return $this->children;
  }
}


class_alias(Group::class, 'Google_Service_Slides_Group');
