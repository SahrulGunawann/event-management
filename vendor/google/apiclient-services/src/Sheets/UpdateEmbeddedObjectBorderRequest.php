<?php


namespace Google\Service\Sheets;

class UpdateEmbeddedObjectBorderRequest extends \Google\Model
{
  protected $borderType = EmbeddedObjectBorder::class;
  protected $borderDataType = '';
  
  public $fields;
  
  public $objectId;

  
  public function setBorder(EmbeddedObjectBorder $border)
  {
    $this->border = $border;
  }
  
  public function getBorder()
  {
    return $this->border;
  }
  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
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


class_alias(UpdateEmbeddedObjectBorderRequest::class, 'Google_Service_Sheets_UpdateEmbeddedObjectBorderRequest');
