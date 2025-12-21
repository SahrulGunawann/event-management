<?php


namespace Google\Service\CloudSearch;

class AttributeSet extends \Google\Collection
{
  protected $collection_key = 'messageKeys';
  
  public $attributeId;
  
  public $attributeValue;
  protected $messageKeysType = MultiKey::class;
  protected $messageKeysDataType = 'array';

  
  public function setAttributeId($attributeId)
  {
    $this->attributeId = $attributeId;
  }
  
  public function getAttributeId()
  {
    return $this->attributeId;
  }
  
  public function setAttributeValue($attributeValue)
  {
    $this->attributeValue = $attributeValue;
  }
  
  public function getAttributeValue()
  {
    return $this->attributeValue;
  }
  
  public function setMessageKeys($messageKeys)
  {
    $this->messageKeys = $messageKeys;
  }
  
  public function getMessageKeys()
  {
    return $this->messageKeys;
  }
}


class_alias(AttributeSet::class, 'Google_Service_CloudSearch_AttributeSet');
