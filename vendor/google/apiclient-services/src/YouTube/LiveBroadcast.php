<?php


namespace Google\Service\YouTube;

class LiveBroadcast extends \Google\Model
{
  protected $contentDetailsType = LiveBroadcastContentDetails::class;
  protected $contentDetailsDataType = '';
  
  public $etag;
  
  public $id;
  
  public $kind;
  protected $monetizationDetailsType = LiveBroadcastMonetizationDetails::class;
  protected $monetizationDetailsDataType = '';
  protected $snippetType = LiveBroadcastSnippet::class;
  protected $snippetDataType = '';
  protected $statisticsType = LiveBroadcastStatistics::class;
  protected $statisticsDataType = '';
  protected $statusType = LiveBroadcastStatus::class;
  protected $statusDataType = '';

  
  public function setContentDetails(LiveBroadcastContentDetails $contentDetails)
  {
    $this->contentDetails = $contentDetails;
  }
  
  public function getContentDetails()
  {
    return $this->contentDetails;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMonetizationDetails(LiveBroadcastMonetizationDetails $monetizationDetails)
  {
    $this->monetizationDetails = $monetizationDetails;
  }
  
  public function getMonetizationDetails()
  {
    return $this->monetizationDetails;
  }
  
  public function setSnippet(LiveBroadcastSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setStatistics(LiveBroadcastStatistics $statistics)
  {
    $this->statistics = $statistics;
  }
  
  public function getStatistics()
  {
    return $this->statistics;
  }
  
  public function setStatus(LiveBroadcastStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(LiveBroadcast::class, 'Google_Service_YouTube_LiveBroadcast');
