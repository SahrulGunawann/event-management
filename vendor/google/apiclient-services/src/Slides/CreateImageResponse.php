<?php


namespace Google\Service\Slides;

class CreateImageResponse extends \Google\Model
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


class_alias(CreateImageResponse::class, 'Google_Service_Slides_CreateImageResponse');
