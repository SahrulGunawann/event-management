<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2CommandTask extends \Google\Model
{
  protected $expectedOutputsType = GoogleDevtoolsRemoteworkersV1test2CommandTaskOutputs::class;
  protected $expectedOutputsDataType = '';
  protected $inputsType = GoogleDevtoolsRemoteworkersV1test2CommandTaskInputs::class;
  protected $inputsDataType = '';
  protected $timeoutsType = GoogleDevtoolsRemoteworkersV1test2CommandTaskTimeouts::class;
  protected $timeoutsDataType = '';

  
  public function setExpectedOutputs(GoogleDevtoolsRemoteworkersV1test2CommandTaskOutputs $expectedOutputs)
  {
    $this->expectedOutputs = $expectedOutputs;
  }
  
  public function getExpectedOutputs()
  {
    return $this->expectedOutputs;
  }
  
  public function setInputs(GoogleDevtoolsRemoteworkersV1test2CommandTaskInputs $inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setTimeouts(GoogleDevtoolsRemoteworkersV1test2CommandTaskTimeouts $timeouts)
  {
    $this->timeouts = $timeouts;
  }
  
  public function getTimeouts()
  {
    return $this->timeouts;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2CommandTask::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2CommandTask');
