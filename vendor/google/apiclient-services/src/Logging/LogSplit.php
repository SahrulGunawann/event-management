<?php


namespace Google\Service\Logging;

class LogSplit extends \Google\Model
{
  
  public $index;
  
  public $totalSplits;
  
  public $uid;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setTotalSplits($totalSplits)
  {
    $this->totalSplits = $totalSplits;
  }
  
  public function getTotalSplits()
  {
    return $this->totalSplits;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(LogSplit::class, 'Google_Service_Logging_LogSplit');
