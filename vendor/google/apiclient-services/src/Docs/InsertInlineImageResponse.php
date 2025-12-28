<?php


namespace Google\Service\Docs;

class InsertInlineImageResponse extends \Google\Model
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


class_alias(InsertInlineImageResponse::class, 'Google_Service_Docs_InsertInlineImageResponse');
