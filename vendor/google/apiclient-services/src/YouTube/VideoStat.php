<?php


namespace Google\Service\YouTube;

class VideoStat extends \Google\Model
{
  protected $contentDetailsType = VideoStatsContentDetails::class;
  protected $contentDetailsDataType = '';
  
  public $etag;
  
  public $kind;
  
  public $name;
  protected $snippetType = VideoStatsSnippet::class;
  protected $snippetDataType = '';
  protected $statisticsType = VideoStatsStatistics::class;
  protected $statisticsDataType = '';
  
  public $videoId;

  
  public function setContentDetails(VideoStatsContentDetails $contentDetails)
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
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSnippet(VideoStatsSnippet $snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
  
  public function setStatistics(VideoStatsStatistics $statistics)
  {
    $this->statistics = $statistics;
  }
  
  public function getStatistics()
  {
    return $this->statistics;
  }
  
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  
  public function getVideoId()
  {
    return $this->videoId;
  }
}


class_alias(VideoStat::class, 'Google_Service_YouTube_VideoStat');
