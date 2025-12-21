<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2Command extends \Google\Collection
{
  protected $collection_key = 'outputPaths';
  public $arguments;
  protected $environmentVariablesType = BuildBazelRemoteExecutionV2CommandEnvironmentVariable::class;
  protected $environmentVariablesDataType = 'array';
  public $outputDirectories;
  public $outputFiles;
  public $outputNodeProperties;
  public $outputPaths;
  protected $platformType = BuildBazelRemoteExecutionV2Platform::class;
  protected $platformDataType = '';
  public $workingDirectory;

  public function setArguments($arguments)
  {
    $this->arguments = $arguments;
  }
  public function getArguments()
  {
    return $this->arguments;
  }
  
  public function setEnvironmentVariables($environmentVariables)
  {
    $this->environmentVariables = $environmentVariables;
  }
  
  public function getEnvironmentVariables()
  {
    return $this->environmentVariables;
  }
  public function setOutputDirectories($outputDirectories)
  {
    $this->outputDirectories = $outputDirectories;
  }
  public function getOutputDirectories()
  {
    return $this->outputDirectories;
  }
  public function setOutputFiles($outputFiles)
  {
    $this->outputFiles = $outputFiles;
  }
  public function getOutputFiles()
  {
    return $this->outputFiles;
  }
  public function setOutputNodeProperties($outputNodeProperties)
  {
    $this->outputNodeProperties = $outputNodeProperties;
  }
  public function getOutputNodeProperties()
  {
    return $this->outputNodeProperties;
  }
  public function setOutputPaths($outputPaths)
  {
    $this->outputPaths = $outputPaths;
  }
  public function getOutputPaths()
  {
    return $this->outputPaths;
  }
  
  public function setPlatform(BuildBazelRemoteExecutionV2Platform $platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  public function setWorkingDirectory($workingDirectory)
  {
    $this->workingDirectory = $workingDirectory;
  }
  public function getWorkingDirectory()
  {
    return $this->workingDirectory;
  }
}


class_alias(BuildBazelRemoteExecutionV2Command::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2Command');
