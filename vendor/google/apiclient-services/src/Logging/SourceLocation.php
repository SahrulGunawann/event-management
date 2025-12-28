<?php


namespace Google\Service\Logging;

class SourceLocation extends \Google\Model
{
  
  public $file;
  
  public $functionName;
  
  public $line;

  
  public function setFile($file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setFunctionName($functionName)
  {
    $this->functionName = $functionName;
  }
  
  public function getFunctionName()
  {
    return $this->functionName;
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


class_alias(SourceLocation::class, 'Google_Service_Logging_SourceLocation');
