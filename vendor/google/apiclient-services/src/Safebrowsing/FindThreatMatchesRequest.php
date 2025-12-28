<?php


namespace Google\Service\Safebrowsing;

class FindThreatMatchesRequest extends \Google\Model
{
  protected $clientType = ClientInfo::class;
  protected $clientDataType = '';
  public $client;
  protected $threatInfoType = ThreatInfo::class;
  protected $threatInfoDataType = '';
  public $threatInfo;

  
  public function setClient(ClientInfo $client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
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


class_alias(FindThreatMatchesRequest::class, 'Google_Service_Safebrowsing_FindThreatMatchesRequest');
