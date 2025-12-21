<?php


namespace Google\Service\Script;

class ExecutionError extends \Google\Collection
{
  protected $collection_key = 'scriptStackTraceElements';
  
  public $errorMessage;
  
  public $errorType;
  protected $scriptStackTraceElementsType = ScriptStackTraceElement::class;
  protected $scriptStackTraceElementsDataType = 'array';

  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setErrorType($errorType)
  {
    $this->errorType = $errorType;
  }
  
  public function getErrorType()
  {
    return $this->errorType;
  }
  
  public function setScriptStackTraceElements($scriptStackTraceElements)
  {
    $this->scriptStackTraceElements = $scriptStackTraceElements;
  }
  
  public function getScriptStackTraceElements()
  {
    return $this->scriptStackTraceElements;
  }
}


class_alias(ExecutionError::class, 'Google_Service_Script_ExecutionError');
