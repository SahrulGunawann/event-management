<?php


namespace Google\Service\CloudSearch;

class ItemStructuredData extends \Google\Model
{
  
  public $hash;
  protected $objectType = StructuredDataObject::class;
  protected $objectDataType = '';

  
  public function setHash($hash)
  {
    $this->hash = $hash;
  }
  
  public function getHash()
  {
    return $this->hash;
  }
  
  public function setObject(StructuredDataObject $object)
  {
    $this->object = $object;
  }
  
  public function getObject()
  {
    return $this->object;
  }
}


class_alias(ItemStructuredData::class, 'Google_Service_CloudSearch_ItemStructuredData');
