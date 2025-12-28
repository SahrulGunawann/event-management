<?php


namespace Google\Service\CloudSearch;

class ErrorMessage extends \Google\Model
{
  
  public $errorMessage;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(ErrorMessage::class, 'Google_Service_CloudSearch_ErrorMessage');
