<?php


namespace Google\Service\CloudDomains;

class DomainForwarding extends \Google\Model
{
  
  public const REDIRECT_TYPE_REDIRECT_TYPE_UNSPECIFIED = 'REDIRECT_TYPE_UNSPECIFIED';
  
  public const REDIRECT_TYPE_TEMPORARY = 'TEMPORARY';
  
  public const REDIRECT_TYPE_PERMANENT = 'PERMANENT';
  
  public $pathForwarding;
  
  public $pemCertificate;
  
  public $redirectType;
  
  public $sslEnabled;
  
  public $subdomain;
  
  public $targetUri;

  
  public function setPathForwarding($pathForwarding)
  {
    $this->pathForwarding = $pathForwarding;
  }
  
  public function getPathForwarding()
  {
    return $this->pathForwarding;
  }
  
  public function setPemCertificate($pemCertificate)
  {
    $this->pemCertificate = $pemCertificate;
  }
  
  public function getPemCertificate()
  {
    return $this->pemCertificate;
  }
  
  public function setRedirectType($redirectType)
  {
    $this->redirectType = $redirectType;
  }
  
  public function getRedirectType()
  {
    return $this->redirectType;
  }
  
  public function setSslEnabled($sslEnabled)
  {
    $this->sslEnabled = $sslEnabled;
  }
  
  public function getSslEnabled()
  {
    return $this->sslEnabled;
  }
  
  public function setSubdomain($subdomain)
  {
    $this->subdomain = $subdomain;
  }
  
  public function getSubdomain()
  {
    return $this->subdomain;
  }
  
  public function setTargetUri($targetUri)
  {
    $this->targetUri = $targetUri;
  }
  
  public function getTargetUri()
  {
    return $this->targetUri;
  }
}


class_alias(DomainForwarding::class, 'Google_Service_CloudDomains_DomainForwarding');
