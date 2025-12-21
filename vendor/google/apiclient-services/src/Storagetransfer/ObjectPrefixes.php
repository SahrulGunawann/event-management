<?php


namespace Google\Service\Storagetransfer;

class ObjectPrefixes extends \Google\Collection
{
  protected $collection_key = 'objectPrefixes';
  protected $objectPrefixesType = ObjectPrefix::class;
  protected $objectPrefixesDataType = 'array';

  
  public function setObjectPrefixes($objectPrefixes)
  {
    $this->objectPrefixes = $objectPrefixes;
  }
  
  public function getObjectPrefixes()
  {
    return $this->objectPrefixes;
  }
}


class_alias(ObjectPrefixes::class, 'Google_Service_Storagetransfer_ObjectPrefixes');
