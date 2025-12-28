<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2CommandTaskOutputs extends \Google\Collection
{
  protected $collection_key = 'files';
  public $directories;
  public $files;
  public $stderrDestination;
  public $stdoutDestination;

  public function setDirectories($directories)
  {
    $this->directories = $directories;
  }
  public function getDirectories()
  {
    return $this->directories;
  }
  public function setFiles($files)
  {
    $this->files = $files;
  }
  public function getFiles()
  {
    return $this->files;
  }
  public function setStderrDestination($stderrDestination)
  {
    $this->stderrDestination = $stderrDestination;
  }
  public function getStderrDestination()
  {
    return $this->stderrDestination;
  }
  public function setStdoutDestination($stdoutDestination)
  {
    $this->stdoutDestination = $stdoutDestination;
  }
  public function getStdoutDestination()
  {
    return $this->stdoutDestination;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2CommandTaskOutputs::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2CommandTaskOutputs');
