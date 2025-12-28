<?php


namespace Google\Service\Sheets;

class DeleteEmbeddedObjectRequest extends \Google\Model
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


class_alias(DeleteEmbeddedObjectRequest::class, 'Google_Service_Sheets_DeleteEmbeddedObjectRequest');
