<?php


namespace Google\Service\Docs;

class PositionedObjectProperties extends \Google\Model
{
  protected $embeddedObjectType = EmbeddedObject::class;
  protected $embeddedObjectDataType = '';
  protected $positioningType = PositionedObjectPositioning::class;
  protected $positioningDataType = '';

  
  public function setEmbeddedObject(EmbeddedObject $embeddedObject)
  {
    $this->embeddedObject = $embeddedObject;
  }
  
  public function getEmbeddedObject()
  {
    return $this->embeddedObject;
  }
  
  public function setPositioning(PositionedObjectPositioning $positioning)
  {
    $this->positioning = $positioning;
  }
  
  public function getPositioning()
  {
    return $this->positioning;
  }
}


class_alias(PositionedObjectProperties::class, 'Google_Service_Docs_PositionedObjectProperties');
