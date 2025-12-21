<?php


namespace Google\Service\CloudTrace;

class StackFrame extends \Google\Model
{
  
  public $columnNumber;
  protected $fileNameType = TruncatableString::class;
  protected $fileNameDataType = '';
  protected $functionNameType = TruncatableString::class;
  protected $functionNameDataType = '';
  
  public $lineNumber;
  protected $loadModuleType = Module::class;
  protected $loadModuleDataType = '';
  protected $originalFunctionNameType = TruncatableString::class;
  protected $originalFunctionNameDataType = '';
  protected $sourceVersionType = TruncatableString::class;
  protected $sourceVersionDataType = '';

  
  public function setColumnNumber($columnNumber)
  {
    $this->columnNumber = $columnNumber;
  }
  
  public function getColumnNumber()
  {
    return $this->columnNumber;
  }
  
  public function setFileName(TruncatableString $fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setFunctionName(TruncatableString $functionName)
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
  
  public function setLoadModule(Module $loadModule)
  {
    $this->loadModule = $loadModule;
  }
  
  public function getLoadModule()
  {
    return $this->loadModule;
  }
  
  public function setOriginalFunctionName(TruncatableString $originalFunctionName)
  {
    $this->originalFunctionName = $originalFunctionName;
  }
  
  public function getOriginalFunctionName()
  {
    return $this->originalFunctionName;
  }
  
  public function setSourceVersion(TruncatableString $sourceVersion)
  {
    $this->sourceVersion = $sourceVersion;
  }
  
  public function getSourceVersion()
  {
    return $this->sourceVersion;
  }
}


class_alias(StackFrame::class, 'Google_Service_CloudTrace_StackFrame');
