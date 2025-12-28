<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4ClientInfo extends \Google\Model
{
  
  public $clientId;
  
  public $clientVersion;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientVersion($clientVersion)
  {
    $this->clientVersion = $clientVersion;
  }
  
  public function getClientVersion()
  {
    return $this->clientVersion;
  }
}


class_alias(GoogleSecuritySafebrowsingV4ClientInfo::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4ClientInfo');
