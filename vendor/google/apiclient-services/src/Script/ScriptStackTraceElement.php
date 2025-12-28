<?php


namespace Google\Service\Script;

class ScriptStackTraceElement extends \Google\Model
{
  
  public $function;
  
  public $lineNumber;

  
  public function setFunction($function)
  {
    $this->function = $function;
  }
  
  public function getFunction()
  {
    return $this->function;
  }
  
  public function setLineNumber($lineNumber)
  {
    $this->lineNumber = $lineNumber;
  }
  
  public function getLineNumber()
  {
    return $this->lineNumber;
  }
}


class_alias(ScriptStackTraceElement::class, 'Google_Service_Script_ScriptStackTraceElement');
