<?php


namespace Google\Service\Docs;

class EndOfSegmentLocation extends \Google\Model
{
  
  public $segmentId;
  
  public $tabId;

  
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


class_alias(EndOfSegmentLocation::class, 'Google_Service_Docs_EndOfSegmentLocation');
