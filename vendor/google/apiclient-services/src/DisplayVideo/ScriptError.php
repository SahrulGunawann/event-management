<?php


namespace Google\Service\DisplayVideo;

class ScriptError extends \Google\Model
{
  
  public const ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_SYNTAX_ERROR = 'SYNTAX_ERROR';
  
  public const ERROR_CODE_DEPRECATED_SYNTAX = 'DEPRECATED_SYNTAX';
  
  public const ERROR_CODE_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public $column;
  
  public $errorCode;
  
  public $errorMessage;
  
  public $line;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setLine($line)
  {
    $this->line = $line;
  }
  
  public function getLine()
  {
    return $this->line;
  }
}


class_alias(ScriptError::class, 'Google_Service_DisplayVideo_ScriptError');
