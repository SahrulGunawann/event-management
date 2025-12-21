<?php


namespace Google\Service\Clouderrorreporting;

class SourceLocation extends \Google\Model
{
  
  public $filePath;
  
  public $functionName;
  
  public $lineNumber;

  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
  }
  
  public function setFunctionName($functionName)
  {
    $this->functionName = $functionName;
  }
  
  public function getFunctionName()
  {
    return $this->functionName;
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


class_alias(SourceLocation::class, 'Google_Service_Clouderrorreporting_SourceLocation');
