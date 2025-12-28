<?php


namespace Google\Service\Slides;

class CreateVideoResponse extends \Google\Model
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


class_alias(CreateVideoResponse::class, 'Google_Service_Slides_CreateVideoResponse');
