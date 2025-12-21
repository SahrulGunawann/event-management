<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2CommandTaskInputs extends \Google\Collection
{
  protected $collection_key = 'inlineBlobs';
  public $arguments;
  protected $environmentVariablesType = GoogleDevtoolsRemoteworkersV1test2CommandTaskInputsEnvironmentVariable::class;
  protected $environmentVariablesDataType = 'array';
  protected $filesType = GoogleDevtoolsRemoteworkersV1test2Digest::class;
  protected $filesDataType = 'array';
  protected $inlineBlobsType = GoogleDevtoolsRemoteworkersV1test2Blob::class;
  protected $inlineBlobsDataType = 'array';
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
  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setInlineBlobs($inlineBlobs)
  {
    $this->inlineBlobs = $inlineBlobs;
  }
  
  public function getInlineBlobs()
  {
    return $this->inlineBlobs;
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


class_alias(GoogleDevtoolsRemoteworkersV1test2CommandTaskInputs::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2CommandTaskInputs');
