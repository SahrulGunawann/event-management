<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ExecuteOperationMetadata extends \Google\Model
{
  protected $actionDigestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $actionDigestDataType = '';
  public $stage;
  public $stderrStreamName;
  public $stdoutStreamName;

  
  public function setActionDigest(BuildBazelRemoteExecutionV2Digest $actionDigest)
  {
    $this->actionDigest = $actionDigest;
  }
  
  public function getActionDigest()
  {
    return $this->actionDigest;
  }
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  public function getStage()
  {
    return $this->stage;
  }
  public function setStderrStreamName($stderrStreamName)
  {
    $this->stderrStreamName = $stderrStreamName;
  }
  public function getStderrStreamName()
  {
    return $this->stderrStreamName;
  }
  public function setStdoutStreamName($stdoutStreamName)
  {
    $this->stdoutStreamName = $stdoutStreamName;
  }
  public function getStdoutStreamName()
  {
    return $this->stdoutStreamName;
  }
}


class_alias(BuildBazelRemoteExecutionV2ExecuteOperationMetadata::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ExecuteOperationMetadata');
