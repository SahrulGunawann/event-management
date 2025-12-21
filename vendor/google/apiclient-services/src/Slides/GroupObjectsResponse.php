<?php


namespace Google\Service\Slides;

class GroupObjectsResponse extends \Google\Model
{
  
  public $objectId;

  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
}


class_alias(GroupObjectsResponse::class, 'Google_Service_Slides_GroupObjectsResponse');
