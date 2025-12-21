<?php


namespace Google\Service\Slides;

class CreateShapeResponse extends \Google\Model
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


class_alias(CreateShapeResponse::class, 'Google_Service_Slides_CreateShapeResponse');
