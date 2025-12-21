<?php


namespace Google\Service\SiteVerification;

class SiteVerificationWebResourceResourceSite extends \Google\Model
{
  
  public $identifier;
  
  public $type;

  
  public function setIdentifier($identifier)
  {
    $this->identifier = $identifier;
  }
  
  public function getIdentifier()
  {
    return $this->identifier;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SiteVerificationWebResourceResourceSite::class, 'Google_Service_SiteVerification_SiteVerificationWebResourceResourceSite');
