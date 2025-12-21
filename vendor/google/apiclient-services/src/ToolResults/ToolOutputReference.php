<?php


namespace Google\Service\ToolResults;

class ToolOutputReference extends \Google\Model
{
  protected $creationTimeType = Timestamp::class;
  protected $creationTimeDataType = '';
  protected $outputType = FileReference::class;
  protected $outputDataType = '';
  protected $testCaseType = TestCaseReference::class;
  protected $testCaseDataType = '';

  
  public function setCreationTime(Timestamp $creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setOutput(FileReference $output)
  {
    $this->output = $output;
  }
  
  public function getOutput()
  {
    return $this->output;
  }
  
  public function setTestCase(TestCaseReference $testCase)
  {
    $this->testCase = $testCase;
  }
  
  public function getTestCase()
  {
    return $this->testCase;
  }
}


class_alias(ToolOutputReference::class, 'Google_Service_ToolResults_ToolOutputReference');
