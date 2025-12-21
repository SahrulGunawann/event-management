<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceDestinationNotWorking extends \Google\Model
{
  
  public const DEVICE_AD_POLICY_TOPIC_EVIDENCE_DESTINATION_NOT_WORKING_DEVICE_TYPE_UNKNOWN = 'AD_POLICY_TOPIC_EVIDENCE_DESTINATION_NOT_WORKING_DEVICE_TYPE_UNKNOWN';
  
  public const DEVICE_DESKTOP = 'DESKTOP';
  
  public const DEVICE_ANDROID = 'ANDROID';
  
  public const DEVICE_IOS = 'IOS';
  
  public const DNS_ERROR_TYPE_AD_POLICY_TOPIC_EVIDENCE_DESTINATION_NOT_WORKING_DNS_ERROR_TYPE_UNKNOWN = 'AD_POLICY_TOPIC_EVIDENCE_DESTINATION_NOT_WORKING_DNS_ERROR_TYPE_UNKNOWN';
  
  public const DNS_ERROR_TYPE_HOSTNAME_NOT_FOUND = 'HOSTNAME_NOT_FOUND';
  
  public const DNS_ERROR_TYPE_GOOGLE_CRAWLER_DNS_ISSUE = 'GOOGLE_CRAWLER_DNS_ISSUE';
  
  public $device;
  
  public $dnsErrorType;
  
  public $expandedUri;
  
  public $httpErrorCode;
  
  public $lastCheckedTime;

  
  public function setDevice($device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setDnsErrorType($dnsErrorType)
  {
    $this->dnsErrorType = $dnsErrorType;
  }
  
  public function getDnsErrorType()
  {
    return $this->dnsErrorType;
  }
  
  public function setExpandedUri($expandedUri)
  {
    $this->expandedUri = $expandedUri;
  }
  
  public function getExpandedUri()
  {
    return $this->expandedUri;
  }
  
  public function setHttpErrorCode($httpErrorCode)
  {
    $this->httpErrorCode = $httpErrorCode;
  }
  
  public function getHttpErrorCode()
  {
    return $this->httpErrorCode;
  }
  
  public function setLastCheckedTime($lastCheckedTime)
  {
    $this->lastCheckedTime = $lastCheckedTime;
  }
  
  public function getLastCheckedTime()
  {
    return $this->lastCheckedTime;
  }
}


class_alias(AdPolicyTopicEvidenceDestinationNotWorking::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceDestinationNotWorking');
