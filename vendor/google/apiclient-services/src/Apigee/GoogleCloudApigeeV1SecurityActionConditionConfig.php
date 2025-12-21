<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityActionConditionConfig extends \Google\Collection
{
  protected $collection_key = 'userAgents';
  
  public $accessTokens;
  
  public $apiKeys;
  
  public $apiProducts;
  
  public $asns;
  
  public $botReasons;
  
  public $developerApps;
  
  public $developers;
  
  public $httpMethods;
  
  public $ipAddressRanges;
  
  public $regionCodes;
  
  public $userAgents;

  
  public function setAccessTokens($accessTokens)
  {
    $this->accessTokens = $accessTokens;
  }
  
  public function getAccessTokens()
  {
    return $this->accessTokens;
  }
  
  public function setApiKeys($apiKeys)
  {
    $this->apiKeys = $apiKeys;
  }
  
  public function getApiKeys()
  {
    return $this->apiKeys;
  }
  
  public function setApiProducts($apiProducts)
  {
    $this->apiProducts = $apiProducts;
  }
  
  public function getApiProducts()
  {
    return $this->apiProducts;
  }
  
  public function setAsns($asns)
  {
    $this->asns = $asns;
  }
  
  public function getAsns()
  {
    return $this->asns;
  }
  
  public function setBotReasons($botReasons)
  {
    $this->botReasons = $botReasons;
  }
  
  public function getBotReasons()
  {
    return $this->botReasons;
  }
  
  public function setDeveloperApps($developerApps)
  {
    $this->developerApps = $developerApps;
  }
  
  public function getDeveloperApps()
  {
    return $this->developerApps;
  }
  
  public function setDevelopers($developers)
  {
    $this->developers = $developers;
  }
  
  public function getDevelopers()
  {
    return $this->developers;
  }
  
  public function setHttpMethods($httpMethods)
  {
    $this->httpMethods = $httpMethods;
  }
  
  public function getHttpMethods()
  {
    return $this->httpMethods;
  }
  
  public function setIpAddressRanges($ipAddressRanges)
  {
    $this->ipAddressRanges = $ipAddressRanges;
  }
  
  public function getIpAddressRanges()
  {
    return $this->ipAddressRanges;
  }
  
  public function setRegionCodes($regionCodes)
  {
    $this->regionCodes = $regionCodes;
  }
  
  public function getRegionCodes()
  {
    return $this->regionCodes;
  }
  
  public function setUserAgents($userAgents)
  {
    $this->userAgents = $userAgents;
  }
  
  public function getUserAgents()
  {
    return $this->userAgents;
  }
}


class_alias(GoogleCloudApigeeV1SecurityActionConditionConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityActionConditionConfig');
