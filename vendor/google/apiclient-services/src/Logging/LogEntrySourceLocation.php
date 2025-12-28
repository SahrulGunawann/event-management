<?php


namespace Google\Service\Logging;

class LogEntrySourceLocation extends \Google\Model
{
  
  public $file;
  
  public $function;
  
  public $line;

  
  public function setFile($file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setFunction($function)
  {
    $this->function = $function;
  }
  
  public function getFunction()
  {
    return $this->function;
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


class_alias(LogEntrySourceLocation::class, 'Google_Service_Logging_LogEntrySourceLocation');
