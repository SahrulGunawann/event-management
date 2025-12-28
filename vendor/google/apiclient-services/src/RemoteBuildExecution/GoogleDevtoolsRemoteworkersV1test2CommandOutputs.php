<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2CommandOutputs extends \Google\Model
{
  public $exitCode;
  protected $outputsType = GoogleDevtoolsRemoteworkersV1test2Digest::class;
  protected $outputsDataType = '';

  public function setExitCode($exitCode)
  {
    $this->exitCode = $exitCode;
  }
  public function getExitCode()
  {
    return $this->exitCode;
  }
  
  public function setOutputs(GoogleDevtoolsRemoteworkersV1test2Digest $outputs)
  {
    $this->outputs = $outputs;
  }
  
  public function getOutputs()
  {
    return $this->outputs;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2CommandOutputs::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2CommandOutputs');
