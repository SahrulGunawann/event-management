<?php


namespace Google\Service\Slides;

class DuplicateObjectRequest extends \Google\Model
{
  
  public $objectId;
  
  public $objectIds;

  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setObjectIds($objectIds)
  {
    $this->objectIds = $objectIds;
  }
  
  public function getObjectIds()
  {
    return $this->objectIds;
  }
}


class_alias(DuplicateObjectRequest::class, 'Google_Service_Slides_DuplicateObjectRequest');
