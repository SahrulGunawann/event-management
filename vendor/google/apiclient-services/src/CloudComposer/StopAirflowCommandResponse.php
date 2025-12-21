<?php


namespace Google\Service\CloudComposer;

class StopAirflowCommandResponse extends \Google\Collection
{
  protected $collection_key = 'output';
  
  public $isDone;
  
  public $output;

  
  public function setIsDone($isDone)
  {
    $this->isDone = $isDone;
  }
  
  public function getIsDone()
  {
    return $this->isDone;
  }
  
  public function setOutput($output)
  {
    $this->output = $output;
  }
  
  public function getOutput()
  {
    return $this->output;
  }
}


class_alias(StopAirflowCommandResponse::class, 'Google_Service_CloudComposer_StopAirflowCommandResponse');
