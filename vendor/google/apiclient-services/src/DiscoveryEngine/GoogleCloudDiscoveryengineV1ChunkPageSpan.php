<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ChunkPageSpan extends \Google\Model
{
  
  public $pageEnd;
  
  public $pageStart;

  
  public function setPageEnd($pageEnd)
  {
    $this->pageEnd = $pageEnd;
  }
  
  public function getPageEnd()
  {
    return $this->pageEnd;
  }
  
  public function setPageStart($pageStart)
  {
    $this->pageStart = $pageStart;
  }
  
  public function getPageStart()
  {
    return $this->pageStart;
  }
}


class_alias(GoogleCloudDiscoveryengineV1ChunkPageSpan::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ChunkPageSpan');
