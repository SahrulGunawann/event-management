<?php


namespace Google\Service\CloudSearch;

class AttributeRemoved extends \Google\Collection
{
  protected $collection_key = 'messageKeys';
  
  public $attributeId;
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
  
  public function setMessageKeys($messageKeys)
  {
    $this->messageKeys = $messageKeys;
  }
  
  public function getMessageKeys()
  {
    return $this->messageKeys;
  }
}


class_alias(AttributeRemoved::class, 'Google_Service_CloudSearch_AttributeRemoved');
