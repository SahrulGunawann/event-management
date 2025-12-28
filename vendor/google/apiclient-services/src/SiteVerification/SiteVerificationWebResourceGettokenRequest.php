<?php


namespace Google\Service\SiteVerification;

class SiteVerificationWebResourceGettokenRequest extends \Google\Model
{
  protected $siteType = SiteVerificationWebResourceGettokenRequestSite::class;
  protected $siteDataType = '';
  
  public $verificationMethod;

  
  public function setSite(SiteVerificationWebResourceGettokenRequestSite $site)
  {
    $this->site = $site;
  }
  
  public function getSite()
  {
    return $this->site;
  }
  
  public function setVerificationMethod($verificationMethod)
  {
    $this->verificationMethod = $verificationMethod;
  }
  
  public function getVerificationMethod()
  {
    return $this->verificationMethod;
  }
}


class_alias(SiteVerificationWebResourceGettokenRequest::class, 'Google_Service_SiteVerification_SiteVerificationWebResourceGettokenRequest');
