<?php


namespace Google\Service\ToolResults;

class ToolExitCode extends \Google\Model
{
  
  public $number;

  
  public function setNumber($number)
  {
    $this->number = $number;
  }
  
  public function getNumber()
  {
    return $this->number;
  }
}


class_alias(ToolExitCode::class, 'Google_Service_ToolResults_ToolExitCode');
