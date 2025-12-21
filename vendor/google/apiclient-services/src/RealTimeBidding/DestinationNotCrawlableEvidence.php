<?php


namespace Google\Service\RealTimeBidding;

class DestinationNotCrawlableEvidence extends \Google\Model
{
  
  public const REASON_REASON_UNSPECIFIED = 'REASON_UNSPECIFIED';
  
  public const REASON_UNREACHABLE_ROBOTS = 'UNREACHABLE_ROBOTS';
  
  public const REASON_TIMEOUT_ROBOTS = 'TIMEOUT_ROBOTS';
  
  public const REASON_ROBOTED_DENIED = 'ROBOTED_DENIED';
  
  public const REASON_UNKNOWN = 'UNKNOWN';
  
  public $crawlTime;
  
  public $crawledUrl;
  
  public $reason;

  
  public function setCrawlTime($crawlTime)
  {
    $this->crawlTime = $crawlTime;
  }
  
  public function getCrawlTime()
  {
    return $this->crawlTime;
  }
  
  public function setCrawledUrl($crawledUrl)
  {
    $this->crawledUrl = $crawledUrl;
  }
  
  public function getCrawledUrl()
  {
    return $this->crawledUrl;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(DestinationNotCrawlableEvidence::class, 'Google_Service_RealTimeBidding_DestinationNotCrawlableEvidence');
