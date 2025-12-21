<?php


namespace Google\Service\FirebaseDataConnect;

class SourceLocation extends \Google\Model
{
  
  public $column;
  
  public $line;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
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


class_alias(SourceLocation::class, 'Google_Service_FirebaseDataConnect_SourceLocation');
