<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceExecResourceExec extends \Google\Collection
{
  
  public const INTERPRETER_INTERPRETER_UNSPECIFIED = 'INTERPRETER_UNSPECIFIED';
  
  public const INTERPRETER_NONE = 'NONE';
  
  public const INTERPRETER_SHELL = 'SHELL';
  
  public const INTERPRETER_POWERSHELL = 'POWERSHELL';
  protected $collection_key = 'args';
  
  public $args;
  protected $fileType = OSPolicyResourceFile::class;
  protected $fileDataType = '';
  
  public $interpreter;
  
  public $outputFilePath;
  
  public $script;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setFile(OSPolicyResourceFile $file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
  
  public function setInterpreter($interpreter)
  {
    $this->interpreter = $interpreter;
  }
  
  public function getInterpreter()
  {
    return $this->interpreter;
  }
  
  public function setOutputFilePath($outputFilePath)
  {
    $this->outputFilePath = $outputFilePath;
  }
  
  public function getOutputFilePath()
  {
    return $this->outputFilePath;
  }
  
  public function setScript($script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
  }
}


class_alias(OSPolicyResourceExecResourceExec::class, 'Google_Service_OSConfig_OSPolicyResourceExecResourceExec');
