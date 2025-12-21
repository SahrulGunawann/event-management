<?php


namespace Google\Service\CloudAsset;

class Tag extends \Google\Model
{
  
  public $tagKey;
  
  public $tagKeyId;
  
  public $tagValue;
  
  public $tagValueId;

  
  public function setTagKey($tagKey)
  {
    $this->tagKey = $tagKey;
  }
  
  public function getTagKey()
  {
    return $this->tagKey;
  }
  
  public function setTagKeyId($tagKeyId)
  {
    $this->tagKeyId = $tagKeyId;
  }
  
  public function getTagKeyId()
  {
    return $this->tagKeyId;
  }
  
  public function setTagValue($tagValue)
  {
    $this->tagValue = $tagValue;
  }
  
  public function getTagValue()
  {
    return $this->tagValue;
  }
  
  public function setTagValueId($tagValueId)
  {
    $this->tagValueId = $tagValueId;
  }
  
  public function getTagValueId()
  {
    return $this->tagValueId;
  }
}


class_alias(Tag::class, 'Google_Service_CloudAsset_Tag');
