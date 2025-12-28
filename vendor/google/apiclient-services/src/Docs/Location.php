<?php


namespace Google\Service\Docs;

class Location extends \Google\Model
{
  
  public $index;
  
  public $segmentId;
  
  public $tabId;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setSegmentId($segmentId)
  {
    $this->segmentId = $segmentId;
  }
  
  public function getSegmentId()
  {
    return $this->segmentId;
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


class_alias(Location::class, 'Google_Service_Docs_Location');
