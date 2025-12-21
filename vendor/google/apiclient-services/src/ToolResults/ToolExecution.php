<?php


namespace Google\Service\ToolResults;

class ToolExecution extends \Google\Collection
{
  protected $collection_key = 'toolOutputs';
  
  public $commandLineArguments;
  protected $exitCodeType = ToolExitCode::class;
  protected $exitCodeDataType = '';
  protected $toolLogsType = FileReference::class;
  protected $toolLogsDataType = 'array';
  protected $toolOutputsType = ToolOutputReference::class;
  protected $toolOutputsDataType = 'array';

  
  public function setCommandLineArguments($commandLineArguments)
  {
    $this->commandLineArguments = $commandLineArguments;
  }
  
  public function getCommandLineArguments()
  {
    return $this->commandLineArguments;
  }
  
  public function setExitCode(ToolExitCode $exitCode)
  {
    $this->exitCode = $exitCode;
  }
  
  public function getExitCode()
  {
    return $this->exitCode;
  }
  
  public function setToolLogs($toolLogs)
  {
    $this->toolLogs = $toolLogs;
  }
  
  public function getToolLogs()
  {
    return $this->toolLogs;
  }
  
  public function setToolOutputs($toolOutputs)
  {
    $this->toolOutputs = $toolOutputs;
  }
  
  public function getToolOutputs()
  {
    return $this->toolOutputs;
  }
}


class_alias(ToolExecution::class, 'Google_Service_ToolResults_ToolExecution');
