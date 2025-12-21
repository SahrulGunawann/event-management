<?php


namespace Google\Service\CloudSearch;

class DeepLinkData extends \Google\Collection
{
  protected $collection_key = 'client';
  
  public $appId;
  protected $clientType = PackagingServiceClient::class;
  protected $clientDataType = 'array';
  
  public $deepLinkId;
  
  public $url;

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setDeepLinkId($deepLinkId)
  {
    $this->deepLinkId = $deepLinkId;
  }
  
  public function getDeepLinkId()
  {
    return $this->deepLinkId;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(DeepLinkData::class, 'Google_Service_CloudSearch_DeepLinkData');
