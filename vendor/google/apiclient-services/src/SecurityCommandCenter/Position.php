<?php


namespace Google\Service\SecurityCommandCenter;

class Position extends \Google\Model
{
  
  public $columnNumber;
  
  public $lineNumber;

  
  public function setColumnNumber($columnNumber)
  {
    $this->columnNumber = $columnNumber;
  }
  
  public function getColumnNumber()
  {
    return $this->columnNumber;
  }
  
  public function setLineNumber($lineNumber)
  {
    $this->lineNumber = $lineNumber;
  }
  
  public function getLineNumber()
  {
    return $this->lineNumber;
  }
}


class_alias(Position::class, 'Google_Service_SecurityCommandCenter_Position');
