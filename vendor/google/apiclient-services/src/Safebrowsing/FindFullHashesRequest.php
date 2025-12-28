<?php


namespace Google\Service\Safebrowsing;

class FindFullHashesRequest extends \Google\Collection
{
  protected $collection_key = 'clientStates';
  protected $apiClientType = ClientInfo::class;
  protected $apiClientDataType = '';
  public $apiClient;
  protected $clientType = ClientInfo::class;
  protected $clientDataType = '';
  public $client;
  
  public $clientStates;
  protected $threatInfoType = ThreatInfo::class;
  protected $threatInfoDataType = '';
  public $threatInfo;

  
  public function setApiClient(ClientInfo $apiClient)
  {
    $this->apiClient = $apiClient;
  }
  
  public function getApiClient()
  {
    return $this->apiClient;
  }
  
  public function setClient(ClientInfo $client)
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
  
  public function setThreatInfo(ThreatInfo $threatInfo)
  {
    $this->threatInfo = $threatInfo;
  }
  
  public function getThreatInfo()
  {
    return $this->threatInfo;
  }
}


class_alias(FindFullHashesRequest::class, 'Google_Service_Safebrowsing_FindFullHashesRequest');
