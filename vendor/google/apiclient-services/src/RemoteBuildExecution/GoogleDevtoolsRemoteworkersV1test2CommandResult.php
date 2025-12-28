<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2CommandResult extends \Google\Collection
{
  protected $collection_key = 'metadata';
  public $duration;
  public $exitCode;
  public $metadata;
  protected $outputsType = GoogleDevtoolsRemoteworkersV1test2Digest::class;
  protected $outputsDataType = '';
  public $overhead;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  public function getDuration()
  {
    return $this->duration;
  }
  public function setExitCode($exitCode)
  {
    $this->exitCode = $exitCode;
  }
  public function getExitCode()
  {
    return $this->exitCode;
  }
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setOutputs(GoogleDevtoolsRemoteworkersV1test2Digest $outputs)
  {
    $this->outputs = $outputs;
  }
  
  public function getOutputs()
  {
    return $this->outputs;
  }
  public function setOverhead($overhead)
  {
    $this->overhead = $overhead;
  }
  public function getOverhead()
  {
    return $this->overhead;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2CommandResult::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2CommandResult');
