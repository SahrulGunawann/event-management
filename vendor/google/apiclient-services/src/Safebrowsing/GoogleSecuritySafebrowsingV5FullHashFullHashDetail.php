<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5FullHashFullHashDetail extends \Google\Collection
{
  
  public const THREAT_TYPE_THREAT_TYPE_UNSPECIFIED = 'THREAT_TYPE_UNSPECIFIED';
  
  public const THREAT_TYPE_MALWARE = 'MALWARE';
  
  public const THREAT_TYPE_SOCIAL_ENGINEERING = 'SOCIAL_ENGINEERING';
  
  public const THREAT_TYPE_UNWANTED_SOFTWARE = 'UNWANTED_SOFTWARE';
  
  public const THREAT_TYPE_POTENTIALLY_HARMFUL_APPLICATION = 'POTENTIALLY_HARMFUL_APPLICATION';
  protected $collection_key = 'attributes';
  
  public $attributes;
  
  public $threatType;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setThreatType($threatType)
  {
    $this->threatType = $threatType;
  }
  
  public function getThreatType()
  {
    return $this->threatType;
  }
}


class_alias(GoogleSecuritySafebrowsingV5FullHashFullHashDetail::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5FullHashFullHashDetail');
