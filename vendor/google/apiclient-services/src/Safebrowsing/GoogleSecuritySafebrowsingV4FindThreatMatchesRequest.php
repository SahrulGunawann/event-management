<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4FindThreatMatchesRequest extends \Google\Model
{
  protected $clientType = GoogleSecuritySafebrowsingV4ClientInfo::class;
  protected $clientDataType = '';
  protected $threatInfoType = GoogleSecuritySafebrowsingV4ThreatInfo::class;
  protected $threatInfoDataType = '';

  
  public function setClient(GoogleSecuritySafebrowsingV4ClientInfo $client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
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


class_alias(GoogleSecuritySafebrowsingV4FindThreatMatchesRequest::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4FindThreatMatchesRequest');
