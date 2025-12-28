<?php


namespace Google\Service\CloudComposer;

class PollAirflowCommandResponse extends \Google\Collection
{
  protected $collection_key = 'output';
  protected $exitInfoType = ExitInfo::class;
  protected $exitInfoDataType = '';
  protected $outputType = Line::class;
  protected $outputDataType = 'array';
  
  public $outputEnd;

  
  public function setExitInfo(ExitInfo $exitInfo)
  {
    $this->exitInfo = $exitInfo;
  }
  
  public function getExitInfo()
  {
    return $this->exitInfo;
  }
  
  public function setOutput($output)
  {
    $this->output = $output;
  }
  
  public function getOutput()
  {
    return $this->output;
  }
  
  public function setOutputEnd($outputEnd)
  {
    $this->outputEnd = $outputEnd;
  }
  
  public function getOutputEnd()
  {
    return $this->outputEnd;
  }
}


class_alias(PollAirflowCommandResponse::class, 'Google_Service_CloudComposer_PollAirflowCommandResponse');
