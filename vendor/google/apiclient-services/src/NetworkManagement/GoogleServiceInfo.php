<?php


namespace Google\Service\NetworkManagement;

class GoogleServiceInfo extends \Google\Model
{
  
  public const GOOGLE_SERVICE_TYPE_GOOGLE_SERVICE_TYPE_UNSPECIFIED = 'GOOGLE_SERVICE_TYPE_UNSPECIFIED';
  
  public const GOOGLE_SERVICE_TYPE_IAP = 'IAP';
  
  public const GOOGLE_SERVICE_TYPE_GFE_PROXY_OR_HEALTH_CHECK_PROBER = 'GFE_PROXY_OR_HEALTH_CHECK_PROBER';
  
  public const GOOGLE_SERVICE_TYPE_CLOUD_DNS = 'CLOUD_DNS';
  
  public const GOOGLE_SERVICE_TYPE_GOOGLE_API = 'GOOGLE_API';
  
  public const GOOGLE_SERVICE_TYPE_GOOGLE_API_PSC = 'GOOGLE_API_PSC';
  
  public const GOOGLE_SERVICE_TYPE_GOOGLE_API_VPC_SC = 'GOOGLE_API_VPC_SC';
  
  public const GOOGLE_SERVICE_TYPE_SERVERLESS_VPC_ACCESS = 'SERVERLESS_VPC_ACCESS';
  
  public $googleServiceType;
  
  public $sourceIp;

  
  public function setGoogleServiceType($googleServiceType)
  {
    $this->googleServiceType = $googleServiceType;
  }
  
  public function getGoogleServiceType()
  {
    return $this->googleServiceType;
  }
  
  public function setSourceIp($sourceIp)
  {
    $this->sourceIp = $sourceIp;
  }
  
  public function getSourceIp()
  {
    return $this->sourceIp;
  }
}


class_alias(GoogleServiceInfo::class, 'Google_Service_NetworkManagement_GoogleServiceInfo');
