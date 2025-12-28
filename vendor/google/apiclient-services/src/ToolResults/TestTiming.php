<?php


namespace Google\Service\ToolResults;

class TestTiming extends \Google\Model
{
  protected $testProcessDurationType = Duration::class;
  protected $testProcessDurationDataType = '';

  
  public function setTestProcessDuration(Duration $testProcessDuration)
  {
    $this->testProcessDuration = $testProcessDuration;
  }
  
  public function getTestProcessDuration()
  {
    return $this->testProcessDuration;
  }
}


class_alias(TestTiming::class, 'Google_Service_ToolResults_TestTiming');
