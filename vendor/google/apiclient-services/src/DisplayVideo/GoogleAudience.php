<?php


namespace Google\Service\DisplayVideo;

class GoogleAudience extends \Google\Model
{
  
  public const GOOGLE_AUDIENCE_TYPE_GOOGLE_AUDIENCE_TYPE_UNSPECIFIED = 'GOOGLE_AUDIENCE_TYPE_UNSPECIFIED';
  
  public const GOOGLE_AUDIENCE_TYPE_GOOGLE_AUDIENCE_TYPE_AFFINITY = 'GOOGLE_AUDIENCE_TYPE_AFFINITY';
  
  public const GOOGLE_AUDIENCE_TYPE_GOOGLE_AUDIENCE_TYPE_IN_MARKET = 'GOOGLE_AUDIENCE_TYPE_IN_MARKET';
  
  public const GOOGLE_AUDIENCE_TYPE_GOOGLE_AUDIENCE_TYPE_INSTALLED_APPS = 'GOOGLE_AUDIENCE_TYPE_INSTALLED_APPS';
  
  public const GOOGLE_AUDIENCE_TYPE_GOOGLE_AUDIENCE_TYPE_NEW_MOBILE_DEVICES = 'GOOGLE_AUDIENCE_TYPE_NEW_MOBILE_DEVICES';
  
  public const GOOGLE_AUDIENCE_TYPE_GOOGLE_AUDIENCE_TYPE_LIFE_EVENT = 'GOOGLE_AUDIENCE_TYPE_LIFE_EVENT';
  
  public const GOOGLE_AUDIENCE_TYPE_GOOGLE_AUDIENCE_TYPE_EXTENDED_DEMOGRAPHIC = 'GOOGLE_AUDIENCE_TYPE_EXTENDED_DEMOGRAPHIC';
  
  public $displayName;
  
  public $googleAudienceId;
  
  public $googleAudienceType;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGoogleAudienceId($googleAudienceId)
  {
    $this->googleAudienceId = $googleAudienceId;
  }
  
  public function getGoogleAudienceId()
  {
    return $this->googleAudienceId;
  }
  
  public function setGoogleAudienceType($googleAudienceType)
  {
    $this->googleAudienceType = $googleAudienceType;
  }
  
  public function getGoogleAudienceType()
  {
    return $this->googleAudienceType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleAudience::class, 'Google_Service_DisplayVideo_GoogleAudience');
