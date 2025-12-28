<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoExternalTraffic extends \Google\Model
{
  public const SOURCE_SOURCE_UNSPECIFIED = 'SOURCE_UNSPECIFIED';
  public const SOURCE_APIGEE = 'APIGEE';
  public const SOURCE_SECURITY = 'SECURITY';
  
  public $enableInternalIp;
  
  public $gcpProjectId;
  
  public $gcpProjectNumber;
  
  public $location;
  
  public $retryRequestForQuota;
  
  public $source;

  
  public function setEnableInternalIp($enableInternalIp)
  {
    $this->enableInternalIp = $enableInternalIp;
  }
  
  public function getEnableInternalIp()
  {
    return $this->enableInternalIp;
  }
  
  public function setGcpProjectId($gcpProjectId)
  {
    $this->gcpProjectId = $gcpProjectId;
  }
  
  public function getGcpProjectId()
  {
    return $this->gcpProjectId;
  }
  
  public function setGcpProjectNumber($gcpProjectNumber)
  {
    $this->gcpProjectNumber = $gcpProjectNumber;
  }
  
  public function getGcpProjectNumber()
  {
    return $this->gcpProjectNumber;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setRetryRequestForQuota($retryRequestForQuota)
  {
    $this->retryRequestForQuota = $retryRequestForQuota;
  }
  
  public function getRetryRequestForQuota()
  {
    return $this->retryRequestForQuota;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(EnterpriseCrmEventbusProtoExternalTraffic::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoExternalTraffic');
