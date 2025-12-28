<?php


namespace Google\Service\Docs;

class ObjectReferences extends \Google\Collection
{
  protected $collection_key = 'objectIds';
  
  public $objectIds;

  
  public function setObjectIds($objectIds)
  {
    $this->objectIds = $objectIds;
  }
  
  public function getObjectIds()
  {
    return $this->objectIds;
  }
}


class_alias(ObjectReferences::class, 'Google_Service_Docs_ObjectReferences');
