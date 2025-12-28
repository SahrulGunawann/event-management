<?php


namespace Google\Service\Sheets;

class UpdateEmbeddedObjectPositionRequest extends \Google\Model
{
  
  public $fields;
  protected $newPositionType = EmbeddedObjectPosition::class;
  protected $newPositionDataType = '';
  
  public $objectId;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setNewPosition(EmbeddedObjectPosition $newPosition)
  {
    $this->newPosition = $newPosition;
  }
  
  public function getNewPosition()
  {
    return $this->newPosition;
  }
  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
}


class_alias(UpdateEmbeddedObjectPositionRequest::class, 'Google_Service_Sheets_UpdateEmbeddedObjectPositionRequest');
