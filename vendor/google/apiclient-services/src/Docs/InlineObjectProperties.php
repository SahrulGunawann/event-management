<?php


namespace Google\Service\Docs;

class InlineObjectProperties extends \Google\Model
{
  protected $embeddedObjectType = EmbeddedObject::class;
  protected $embeddedObjectDataType = '';

  
  public function setEmbeddedObject(EmbeddedObject $embeddedObject)
  {
    $this->embeddedObject = $embeddedObject;
  }
  
  public function getEmbeddedObject()
  {
    return $this->embeddedObject;
  }
}


class_alias(InlineObjectProperties::class, 'Google_Service_Docs_InlineObjectProperties');
