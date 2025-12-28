<?php


namespace Google\Service\Slides;

class DeleteObjectRequest extends \Google\Model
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


class_alias(DeleteObjectRequest::class, 'Google_Service_Slides_DeleteObjectRequest');
