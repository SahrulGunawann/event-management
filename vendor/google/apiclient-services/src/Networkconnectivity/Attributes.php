<?php


namespace Google\Service\Networkconnectivity;

class Attributes extends \Google\Model
{
  protected $attributeMapType = AttributeValue::class;
  protected $attributeMapDataType = 'map';
  public $droppedAttributesCount;

  
  public function setAttributeMap($attributeMap)
  {
    $this->attributeMap = $attributeMap;
  }
  
  public function getAttributeMap()
  {
    return $this->attributeMap;
  }
  public function setDroppedAttributesCount($droppedAttributesCount)
  {
    $this->droppedAttributesCount = $droppedAttributesCount;
  }
  public function getDroppedAttributesCount()
  {
    return $this->droppedAttributesCount;
  }
}


class_alias(Attributes::class, 'Google_Service_Networkconnectivity_Attributes');
