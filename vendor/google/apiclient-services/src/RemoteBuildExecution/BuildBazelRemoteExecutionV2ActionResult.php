<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ActionResult extends \Google\Collection
{
  protected $collection_key = 'outputSymlinks';
  protected $executionMetadataType = BuildBazelRemoteExecutionV2ExecutedActionMetadata::class;
  protected $executionMetadataDataType = '';
  public $exitCode;
  protected $outputDirectoriesType = BuildBazelRemoteExecutionV2OutputDirectory::class;
  protected $outputDirectoriesDataType = 'array';
  protected $outputDirectorySymlinksType = BuildBazelRemoteExecutionV2OutputSymlink::class;
  protected $outputDirectorySymlinksDataType = 'array';
  protected $outputFileSymlinksType = BuildBazelRemoteExecutionV2OutputSymlink::class;
  protected $outputFileSymlinksDataType = 'array';
  protected $outputFilesType = BuildBazelRemoteExecutionV2OutputFile::class;
  protected $outputFilesDataType = 'array';
  protected $outputSymlinksType = BuildBazelRemoteExecutionV2OutputSymlink::class;
  protected $outputSymlinksDataType = 'array';
  protected $stderrDigestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $stderrDigestDataType = '';
  public $stderrRaw;
  protected $stdoutDigestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $stdoutDigestDataType = '';
  public $stdoutRaw;

  
  public function setExecutionMetadata(BuildBazelRemoteExecutionV2ExecutedActionMetadata $executionMetadata)
  {
    $this->executionMetadata = $executionMetadata;
  }
  
  public function getExecutionMetadata()
  {
    return $this->executionMetadata;
  }
  public function setExitCode($exitCode)
  {
    $this->exitCode = $exitCode;
  }
  public function getExitCode()
  {
    return $this->exitCode;
  }
  
  public function setOutputDirectories($outputDirectories)
  {
    $this->outputDirectories = $outputDirectories;
  }
  
  public function getOutputDirectories()
  {
    return $this->outputDirectories;
  }
  
  public function setOutputDirectorySymlinks($outputDirectorySymlinks)
  {
    $this->outputDirectorySymlinks = $outputDirectorySymlinks;
  }
  
  public function getOutputDirectorySymlinks()
  {
    return $this->outputDirectorySymlinks;
  }
  
  public function setOutputFileSymlinks($outputFileSymlinks)
  {
    $this->outputFileSymlinks = $outputFileSymlinks;
  }
  
  public function getOutputFileSymlinks()
  {
    return $this->outputFileSymlinks;
  }
  
  public function setOutputFiles($outputFiles)
  {
    $this->outputFiles = $outputFiles;
  }
  
  public function getOutputFiles()
  {
    return $this->outputFiles;
  }
  
  public function setOutputSymlinks($outputSymlinks)
  {
    $this->outputSymlinks = $outputSymlinks;
  }
  
  public function getOutputSymlinks()
  {
    return $this->outputSymlinks;
  }
  
  public function setStderrDigest(BuildBazelRemoteExecutionV2Digest $stderrDigest)
  {
    $this->stderrDigest = $stderrDigest;
  }
  
  public function getStderrDigest()
  {
    return $this->stderrDigest;
  }
  public function setStderrRaw($stderrRaw)
  {
    $this->stderrRaw = $stderrRaw;
  }
  public function getStderrRaw()
  {
    return $this->stderrRaw;
  }
  
  public function setStdoutDigest(BuildBazelRemoteExecutionV2Digest $stdoutDigest)
  {
    $this->stdoutDigest = $stdoutDigest;
  }
  
  public function getStdoutDigest()
  {
    return $this->stdoutDigest;
  }
  public function setStdoutRaw($stdoutRaw)
  {
    $this->stdoutRaw = $stdoutRaw;
  }
  public function getStdoutRaw()
  {
    return $this->stdoutRaw;
  }
}


class_alias(BuildBazelRemoteExecutionV2ActionResult::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ActionResult');
