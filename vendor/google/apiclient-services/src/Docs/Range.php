<?php


namespace Google\Service\Docs;

class Range extends \Google\Model
{
  
  public $endIndex;
  
  public $segmentId;
  
  public $startIndex;
  
  public $tabId;

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setSegmentId($segmentId)
  {
    $this->segmentId = $segmentId;
  }
  
  public function getSegmentId()
  {
    return $this->segmentId;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
  
  public function setTabId($tabId)
  {
    $this->tabId = $tabId;
  }
  
  public function getTabId()
  {
    return $this->tabId;
  }
}


class_alias(Range::class, 'Google_Service_Docs_Range');
