<?php


namespace Google\Service\RealTimeBidding;

class DestinationNotWorkingEvidence extends \Google\Model
{
  
  public const DNS_ERROR_DNS_ERROR_UNSPECIFIED = 'DNS_ERROR_UNSPECIFIED';
  
  public const DNS_ERROR_ERROR_DNS = 'ERROR_DNS';
  
  public const DNS_ERROR_GOOGLE_CRAWLER_DNS_ISSUE = 'GOOGLE_CRAWLER_DNS_ISSUE';
  
  public const INVALID_PAGE_INVALID_PAGE_UNSPECIFIED = 'INVALID_PAGE_UNSPECIFIED';
  
  public const INVALID_PAGE_EMPTY_OR_ERROR_PAGE = 'EMPTY_OR_ERROR_PAGE';
  
  public const PLATFORM_PLATFORM_UNSPECIFIED = 'PLATFORM_UNSPECIFIED';
  
  public const PLATFORM_PERSONAL_COMPUTER = 'PERSONAL_COMPUTER';
  
  public const PLATFORM_ANDROID = 'ANDROID';
  
  public const PLATFORM_IOS = 'IOS';
  
  public const REDIRECTION_ERROR_REDIRECTION_ERROR_UNSPECIFIED = 'REDIRECTION_ERROR_UNSPECIFIED';
  
  public const REDIRECTION_ERROR_TOO_MANY_REDIRECTS = 'TOO_MANY_REDIRECTS';
  
  public const REDIRECTION_ERROR_INVALID_REDIRECT = 'INVALID_REDIRECT';
  
  public const REDIRECTION_ERROR_EMPTY_REDIRECT = 'EMPTY_REDIRECT';
  
  public const REDIRECTION_ERROR_REDIRECT_ERROR_UNKNOWN = 'REDIRECT_ERROR_UNKNOWN';
  
  public const URL_REJECTED_URL_REJECTED_UNSPECIFIED = 'URL_REJECTED_UNSPECIFIED';
  
  public const URL_REJECTED_BAD_REQUEST = 'BAD_REQUEST';
  
  public const URL_REJECTED_MALFORMED_URL = 'MALFORMED_URL';
  
  public const URL_REJECTED_URL_REJECTED_UNKNOWN = 'URL_REJECTED_UNKNOWN';
  
  public $dnsError;
  
  public $expandedUrl;
  
  public $httpError;
  
  public $invalidPage;
  
  public $lastCheckTime;
  
  public $platform;
  
  public $redirectionError;
  
  public $urlRejected;

  
  public function setDnsError($dnsError)
  {
    $this->dnsError = $dnsError;
  }
  
  public function getDnsError()
  {
    return $this->dnsError;
  }
  
  public function setExpandedUrl($expandedUrl)
  {
    $this->expandedUrl = $expandedUrl;
  }
  
  public function getExpandedUrl()
  {
    return $this->expandedUrl;
  }
  
  public function setHttpError($httpError)
  {
    $this->httpError = $httpError;
  }
  
  public function getHttpError()
  {
    return $this->httpError;
  }
  
  public function setInvalidPage($invalidPage)
  {
    $this->invalidPage = $invalidPage;
  }
  
  public function getInvalidPage()
  {
    return $this->invalidPage;
  }
  
  public function setLastCheckTime($lastCheckTime)
  {
    $this->lastCheckTime = $lastCheckTime;
  }
  
  public function getLastCheckTime()
  {
    return $this->lastCheckTime;
  }
  
  public function setPlatform($platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  
  public function setRedirectionError($redirectionError)
  {
    $this->redirectionError = $redirectionError;
  }
  
  public function getRedirectionError()
  {
    return $this->redirectionError;
  }
  
  public function setUrlRejected($urlRejected)
  {
    $this->urlRejected = $urlRejected;
  }
  
  public function getUrlRejected()
  {
    return $this->urlRejected;
  }
}


class_alias(DestinationNotWorkingEvidence::class, 'Google_Service_RealTimeBidding_DestinationNotWorkingEvidence');
