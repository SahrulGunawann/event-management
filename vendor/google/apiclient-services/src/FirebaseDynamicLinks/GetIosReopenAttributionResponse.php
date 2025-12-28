<?php


namespace Google\Service\FirebaseDynamicLinks;

class GetIosReopenAttributionResponse extends \Google\Collection
{
  protected $collection_key = 'warning';
  
  public $deepLink;
  
  public $invitationId;
  
  public $iosMinAppVersion;
  
  public $resolvedLink;
  
  public $utmCampaign;
  
  public $utmContent;
  
  public $utmMedium;
  
  public $utmSource;
  
  public $utmTerm;
  protected $warningType = DynamicLinkWarning::class;
  protected $warningDataType = 'array';

  
  public function setDeepLink($deepLink)
  {
    $this->deepLink = $deepLink;
  }
  
  public function getDeepLink()
  {
    return $this->deepLink;
  }
  
  public function setInvitationId($invitationId)
  {
    $this->invitationId = $invitationId;
  }
  
  public function getInvitationId()
  {
    return $this->invitationId;
  }
  
  public function setIosMinAppVersion($iosMinAppVersion)
  {
    $this->iosMinAppVersion = $iosMinAppVersion;
  }
  
  public function getIosMinAppVersion()
  {
    return $this->iosMinAppVersion;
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
  
  public function setWarning($warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(GetIosReopenAttributionResponse::class, 'Google_Service_FirebaseDynamicLinks_GetIosReopenAttributionResponse');
