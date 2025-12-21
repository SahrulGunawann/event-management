<?php


namespace Google\Service\CloudSearch;

class CustomFunctionReturnValueMarkup extends \Google\Model
{
  
  public $errorMessage;
  
  public $value;

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(CustomFunctionReturnValueMarkup::class, 'Google_Service_CloudSearch_CustomFunctionReturnValueMarkup');
