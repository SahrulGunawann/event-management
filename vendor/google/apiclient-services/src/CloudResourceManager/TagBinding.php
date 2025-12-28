<?php


namespace Google\Service\CloudResourceManager;

class TagBinding extends \Google\Model
{
  
  public $name;
  
  public $parent;
  
  public $tagValue;
  
  public $tagValueNamespacedName;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setTagValue($tagValue)
  {
    $this->tagValue = $tagValue;
  }
  
  public function getTagValue()
  {
    return $this->tagValue;
  }
  
  public function setTagValueNamespacedName($tagValueNamespacedName)
  {
    $this->tagValueNamespacedName = $tagValueNamespacedName;
  }
  
  public function getTagValueNamespacedName()
  {
    return $this->tagValueNamespacedName;
  }
}


class_alias(TagBinding::class, 'Google_Service_CloudResourceManager_TagBinding');
