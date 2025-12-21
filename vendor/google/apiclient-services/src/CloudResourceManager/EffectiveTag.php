<?php


namespace Google\Service\CloudResourceManager;

class EffectiveTag extends \Google\Model
{
  
  public $inherited;
  
  public $namespacedTagKey;
  
  public $namespacedTagValue;
  
  public $tagKey;
  
  public $tagKeyParentName;
  
  public $tagValue;

  
  public function setInherited($inherited)
  {
    $this->inherited = $inherited;
  }
  
  public function getInherited()
  {
    return $this->inherited;
  }
  
  public function setNamespacedTagKey($namespacedTagKey)
  {
    $this->namespacedTagKey = $namespacedTagKey;
  }
  
  public function getNamespacedTagKey()
  {
    return $this->namespacedTagKey;
  }
  
  public function setNamespacedTagValue($namespacedTagValue)
  {
    $this->namespacedTagValue = $namespacedTagValue;
  }
  
  public function getNamespacedTagValue()
  {
    return $this->namespacedTagValue;
  }
  
  public function setTagKey($tagKey)
  {
    $this->tagKey = $tagKey;
  }
  
  public function getTagKey()
  {
    return $this->tagKey;
  }
  
  public function setTagKeyParentName($tagKeyParentName)
  {
    $this->tagKeyParentName = $tagKeyParentName;
  }
  
  public function getTagKeyParentName()
  {
    return $this->tagKeyParentName;
  }
  
  public function setTagValue($tagValue)
  {
    $this->tagValue = $tagValue;
  }
  
  public function getTagValue()
  {
    return $this->tagValue;
  }
}


class_alias(EffectiveTag::class, 'Google_Service_CloudResourceManager_EffectiveTag');
