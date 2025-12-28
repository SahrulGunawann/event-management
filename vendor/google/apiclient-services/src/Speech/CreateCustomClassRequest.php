<?php


namespace Google\Service\Speech;

class CreateCustomClassRequest extends \Google\Model
{
  protected $customClassType = CustomClass::class;
  protected $customClassDataType = '';
  
  public $customClassId;

  
  public function setCustomClass(CustomClass $customClass)
  {
    $this->customClass = $customClass;
  }
  
  public function getCustomClass()
  {
    return $this->customClass;
  }
  
  public function setCustomClassId($customClassId)
  {
    $this->customClassId = $customClassId;
  }
  
  public function getCustomClassId()
  {
    return $this->customClassId;
  }
}


class_alias(CreateCustomClassRequest::class, 'Google_Service_Speech_CreateCustomClassRequest');
