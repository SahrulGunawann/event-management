<?php


namespace Google\Service\Slides;

class CreateTableResponse extends \Google\Model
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


class_alias(CreateTableResponse::class, 'Google_Service_Slides_CreateTableResponse');
