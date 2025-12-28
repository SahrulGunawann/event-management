<?php


namespace Google\Service\Slides;

class UngroupObjectsRequest extends \Google\Collection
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


class_alias(UngroupObjectsRequest::class, 'Google_Service_Slides_UngroupObjectsRequest');
