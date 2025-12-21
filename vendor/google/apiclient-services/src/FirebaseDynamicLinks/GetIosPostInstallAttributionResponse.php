<?php


namespace Google\Service\FirebaseDynamicLinks;

class GetIosPostInstallAttributionResponse extends \Google\Model
{
  
  public const ATTRIBUTION_CONFIDENCE_UNKNOWN_ATTRIBUTION_CONFIDENCE = 'UNKNOWN_ATTRIBUTION_CONFIDENCE';
  
  public const ATTRIBUTION_CONFIDENCE_WEAK = 'WEAK';
  
  public const ATTRIBUTION_CONFIDENCE_DEFAULT = 'DEFAULT';
  
  public const ATTRIBUTION_CONFIDENCE_UNIQUE = 'UNIQUE';
  
  public const REQUEST_IP_VERSION_UNKNOWN_IP_VERSION = 'UNKNOWN_IP_VERSION';
  
  public const REQUEST_IP_VERSION_IP_V4 = 'IP_V4';
  
  public const REQUEST_IP_VERSION_IP_V6 = 'IP_V6';
  
  public $appMinimumVersion;
  
  public $attributionConfidence;
  
  public $deepLink;
  
  public $externalBrowserDestinationLink;
  
  public $fallbackLink;
  
  public $invitationId;
  
  public $isStrongMatchExecutable;
  
  public $matchMessage;
  
  public $requestIpVersion;
  
  public $requestedLink;
  
  public $resolvedLink;
  
  public $utmCampaign;
  
  public $utmContent;
  
  public $utmMedium;
  
  public $utmSource;
  
  public $utmTerm;

  
  public function setAppMinimumVersion($appMinimumVersion)
  {
    $this->appMinimumVersion = $appMinimumVersion;
  }
  
  public function getAppMinimumVersion()
  {
    return $this->appMinimumVersion;
  }
  
  public function setAttributionConfidence($attributionConfidence)
  {
    $this->attributionConfidence = $attributionConfidence;
  }
  
  public function getAttributionConfidence()
  {
    return $this->attributionConfidence;
  }
  
  public function setDeepLink($deepLink)
  {
    $this->deepLink = $deepLink;
  }
  
  public function getDeepLink()
  {
    return $this->deepLink;
  }
  
  public function setExternalBrowserDestinationLink($externalBrowserDestinationLink)
  {
    $this->externalBrowserDestinationLink = $externalBrowserDestinationLink;
  }
  
  public function getExternalBrowserDestinationLink()
  {
    return $this->externalBrowserDestinationLink;
  }
  
  public function setFallbackLink($fallbackLink)
  {
    $this->fallbackLink = $fallbackLink;
  }
  
  public function getFallbackLink()
  {
    return $this->fallbackLink;
  }
  
  public function setInvitationId($invitationId)
  {
    $this->invitationId = $invitationId;
  }
  
  public function getInvitationId()
  {
    return $this->invitationId;
  }
  
  public function setIsStrongMatchExecutable($isStrongMatchExecutable)
  {
    $this->isStrongMatchExecutable = $isStrongMatchExecutable;
  }
  
  public function getIsStrongMatchExecutable()
  {
    return $this->isStrongMatchExecutable;
  }
  
  public function setMatchMessage($matchMessage)
  {
    $this->matchMessage = $matchMessage;
  }
  
  public function getMatchMessage()
  {
    return $this->matchMessage;
  }
  
  public function setRequestIpVersion($requestIpVersion)
  {
    $this->requestIpVersion = $requestIpVersion;
  }
  
  public function getRequestIpVersion()
  {
    return $this->requestIpVersion;
  }
  
  public function setRequestedLink($requestedLink)
  {
    $this->requestedLink = $requestedLink;
  }
  
  public function getRequestedLink()
  {
    return $this->requestedLink;
  }
  
  public function setResolvedLink($resolvedLink)
  {
    $this->resolvedLink = $resolvedLink;
  }
  
  public function getResolvedLink()
  {
    return $this->resolvedLink;
  }
  
  public function setUtmCampaign($utmCampaign)
  {
    $this->utmCampaign = $utmCampaign;
  }
  
  public function getUtmCampaign()
  {
    return $this->utmCampaign;
  }
  
  public function setUtmContent($utmContent)
  {
    $this->utmContent = $utmContent;
  }
  
  public function getUtmContent()
  {
    return $this->utmContent;
  }
  
  public function setUtmMedium($utmMedium)
  {
    $this->utmMedium = $utmMedium;
  }
  
  public function getUtmMedium()
  {
    return $this->utmMedium;
  }
  
  public function setUtmSource($utmSource)
  {
    $this->utmSource = $utmSource;
  }
  
  public function getUtmSource()
  {
    return $this->utmSource;
  }
  
  public function setUtmTerm($utmTerm)
  {
    $this->utmTerm = $utmTerm;
  }
  
  public function getUtmTerm()
  {
    return $this->utmTerm;
  }
}


class_alias(GetIosPostInstallAttributionResponse::class, 'Google_Service_FirebaseDynamicLinks_GetIosPostInstallAttributionResponse');
