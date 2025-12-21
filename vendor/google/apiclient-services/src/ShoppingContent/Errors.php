<?php


namespace Google\Service\ShoppingContent;

class Errors extends \Google\Collection
{
  protected $collection_key = 'errors';
  
  public $code;
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';
  
  public $message;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(Errors::class, 'Google_Service_ShoppingContent_Errors');
