<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4FindFullHashesRequest extends \Google\Collection
{
  protected $collection_key = 'clientStates';
  protected $apiClientType = GoogleSecuritySafebrowsingV4ClientInfo::class;
  protected $apiClientDataType = '';
  protected $clientType = GoogleSecuritySafebrowsingV4ClientInfo::class;
  protected $clientDataType = '';
  
  public $clientStates;
  protected $threatInfoType = GoogleSecuritySafebrowsingV4ThreatInfo::class;
  protected $threatInfoDataType = '';

  
  public function setApiClient(GoogleSecuritySafebrowsingV4ClientInfo $apiClient)
  {
    $this->apiClient = $apiClient;
  }
  
  public function getApiClient()
  {
    return $this->apiClient;
  }
  
  public function setClient(GoogleSecuritySafebrowsingV4ClientInfo $client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setClientStates($clientStates)
  {
    $this->clientStates = $clientStates;
  }
  
  public function getClientStates()
  {
    return $this->clientStates;
  }
  
  public function setThreatInfo(GoogleSecuritySafebrowsingV4ThreatInfo $threatInfo)
  {
    $this->threatInfo = $threatInfo;
  }
  
  public function getThreatInfo()
  {
    return $this->threatInfo;
  }
}


class_alias(GoogleSecuritySafebrowsingV4FindFullHashesRequest::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4FindFullHashesRequest');
