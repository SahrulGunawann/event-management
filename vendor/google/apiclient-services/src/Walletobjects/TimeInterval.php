<?php


namespace Google\Service\Walletobjects;

class TimeInterval extends \Google\Model
{
  protected $endType = DateTime::class;
  protected $endDataType = '';
  
  public $kind;
  protected $startType = DateTime::class;
  protected $startDataType = '';

  
  public function setEnd(DateTime $end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setStart(DateTime $start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(TimeInterval::class, 'Google_Service_Walletobjects_TimeInterval');
