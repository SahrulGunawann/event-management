<?php


namespace Google\Service\Slides;

class CreateSlideResponse extends \Google\Model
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


class_alias(CreateSlideResponse::class, 'Google_Service_Slides_CreateSlideResponse');
