<?php


namespace Google\Service\DriveActivity;

class Copy extends \Google\Model
{
  protected $originalObjectType = TargetReference::class;
  protected $originalObjectDataType = '';

  
  public function setOriginalObject(TargetReference $originalObject)
  {
    $this->originalObject = $originalObject;
  }
  
  public function getOriginalObject()
  {
    return $this->originalObject;
  }
}


class_alias(Copy::class, 'Google_Service_DriveActivity_Copy');
