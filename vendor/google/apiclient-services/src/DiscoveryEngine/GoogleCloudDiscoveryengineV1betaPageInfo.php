<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaPageInfo extends \Google\Model
{
  
  public $pageCategory;
  
  public $pageviewId;
  
  public $referrerUri;
  
  public $uri;

  
  public function setPageCategory($pageCategory)
  {
    $this->pageCategory = $pageCategory;
  }
  
  public function getPageCategory()
  {
    return $this->pageCategory;
  }
  
  public function setPageviewId($pageviewId)
  {
    $this->pageviewId = $pageviewId;
  }
  
  public function getPageviewId()
  {
    return $this->pageviewId;
  }
  
  public function setReferrerUri($referrerUri)
  {
    $this->referrerUri = $referrerUri;
  }
  
  public function getReferrerUri()
  {
    return $this->referrerUri;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaPageInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaPageInfo');
