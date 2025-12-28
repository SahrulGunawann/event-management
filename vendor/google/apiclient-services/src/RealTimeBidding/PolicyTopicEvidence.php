<?php


namespace Google\Service\RealTimeBidding;

class PolicyTopicEvidence extends \Google\Model
{
  protected $destinationNotCrawlableType = DestinationNotCrawlableEvidence::class;
  protected $destinationNotCrawlableDataType = '';
  protected $destinationNotWorkingType = DestinationNotWorkingEvidence::class;
  protected $destinationNotWorkingDataType = '';
  protected $destinationUrlType = DestinationUrlEvidence::class;
  protected $destinationUrlDataType = '';
  protected $domainCallType = DomainCallEvidence::class;
  protected $domainCallDataType = '';
  protected $downloadSizeType = DownloadSizeEvidence::class;
  protected $downloadSizeDataType = '';
  protected $httpCallType = HttpCallEvidence::class;
  protected $httpCallDataType = '';
  protected $httpCookieType = HttpCookieEvidence::class;
  protected $httpCookieDataType = '';

  
  public function setDestinationNotCrawlable(DestinationNotCrawlableEvidence $destinationNotCrawlable)
  {
    $this->destinationNotCrawlable = $destinationNotCrawlable;
  }
  
  public function getDestinationNotCrawlable()
  {
    return $this->destinationNotCrawlable;
  }
  
  public function setDestinationNotWorking(DestinationNotWorkingEvidence $destinationNotWorking)
  {
    $this->destinationNotWorking = $destinationNotWorking;
  }
  
  public function getDestinationNotWorking()
  {
    return $this->destinationNotWorking;
  }
  
  public function setDestinationUrl(DestinationUrlEvidence $destinationUrl)
  {
    $this->destinationUrl = $destinationUrl;
  }
  
  public function getDestinationUrl()
  {
    return $this->destinationUrl;
  }
  
  public function setDomainCall(DomainCallEvidence $domainCall)
  {
    $this->domainCall = $domainCall;
  }
  
  public function getDomainCall()
  {
    return $this->domainCall;
  }
  
  public function setDownloadSize(DownloadSizeEvidence $downloadSize)
  {
    $this->downloadSize = $downloadSize;
  }
  
  public function getDownloadSize()
  {
    return $this->downloadSize;
  }
  
  public function setHttpCall(HttpCallEvidence $httpCall)
  {
    $this->httpCall = $httpCall;
  }
  
  public function getHttpCall()
  {
    return $this->httpCall;
  }
  
  public function setHttpCookie(HttpCookieEvidence $httpCookie)
  {
    $this->httpCookie = $httpCookie;
  }
  
  public function getHttpCookie()
  {
    return $this->httpCookie;
  }
}


class_alias(PolicyTopicEvidence::class, 'Google_Service_RealTimeBidding_PolicyTopicEvidence');
