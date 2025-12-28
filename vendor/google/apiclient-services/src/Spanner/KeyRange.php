<?php


namespace Google\Service\Spanner;

class KeyRange extends \Google\Collection
{
  protected $collection_key = 'startOpen';
  
  public $endClosed;
  
  public $endOpen;
  
  public $startClosed;
  
  public $startOpen;

  
  public function setEndClosed($endClosed)
  {
    $this->endClosed = $endClosed;
  }
  
  public function getEndClosed()
  {
    return $this->endClosed;
  }
  
  public function setEndOpen($endOpen)
  {
    $this->endOpen = $endOpen;
  }
  
  public function getEndOpen()
  {
    return $this->endOpen;
  }
  
  public function setStartClosed($startClosed)
  {
    $this->startClosed = $startClosed;
  }
  
  public function getStartClosed()
  {
    return $this->startClosed;
  }
  
  public function setStartOpen($startOpen)
  {
    $this->startOpen = $startOpen;
  }
  
  public function getStartOpen()
  {
    return $this->startOpen;
  }
}


class_alias(KeyRange::class, 'Google_Service_Spanner_KeyRange');
