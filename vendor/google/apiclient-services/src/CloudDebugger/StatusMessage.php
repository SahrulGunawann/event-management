<?php


namespace Google\Service\CloudDebugger;

class StatusMessage extends \Google\Model
{
  protected $descriptionType = FormatMessage::class;
  protected $descriptionDataType = '';
  
  public $isError;
  
  public $refersTo;

  
  public function setDescription(FormatMessage $description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setIsError($isError)
  {
    $this->isError = $isError;
  }
  
  public function getIsError()
  {
    return $this->isError;
  }
  
  public function setRefersTo($refersTo)
  {
    $this->refersTo = $refersTo;
  }
  
  public function getRefersTo()
  {
    return $this->refersTo;
  }
}


class_alias(StatusMessage::class, 'Google_Service_CloudDebugger_StatusMessage');
