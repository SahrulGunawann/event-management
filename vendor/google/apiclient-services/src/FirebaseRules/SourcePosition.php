<?php


namespace Google\Service\FirebaseRules;

class SourcePosition extends \Google\Model
{
  
  public $column;
  
  public $currentOffset;
  
  public $endOffset;
  
  public $fileName;
  
  public $line;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setCurrentOffset($currentOffset)
  {
    $this->currentOffset = $currentOffset;
  }
  
  public function getCurrentOffset()
  {
    return $this->currentOffset;
  }
  
  public function setEndOffset($endOffset)
  {
    $this->endOffset = $endOffset;
  }
  
  public function getEndOffset()
  {
    return $this->endOffset;
  }
  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setLine($line)
  {
    $this->line = $line;
  }
  
  public function getLine()
  {
    return $this->line;
  }
}


class_alias(SourcePosition::class, 'Google_Service_FirebaseRules_SourcePosition');
