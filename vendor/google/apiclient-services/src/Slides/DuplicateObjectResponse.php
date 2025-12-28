<?php


namespace Google\Service\Slides;

class DuplicateObjectResponse extends \Google\Model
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


class_alias(DuplicateObjectResponse::class, 'Google_Service_Slides_DuplicateObjectResponse');
