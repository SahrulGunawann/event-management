<?php


namespace Google\Service\SiteVerification;

class SiteVerificationWebResourceResource extends \Google\Collection
{
  protected $collection_key = 'owners';
  
  public $id;
  
  public $owners;
  protected $siteType = SiteVerificationWebResourceResourceSite::class;
  protected $siteDataType = '';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setOwners($owners)
  {
    $this->owners = $owners;
  }
  
  public function getOwners()
  {
    return $this->owners;
  }
  
  public function setSite(SiteVerificationWebResourceResourceSite $site)
  {
    $this->site = $site;
  }
  
  public function getSite()
  {
    return $this->site;
  }
}


class_alias(SiteVerificationWebResourceResource::class, 'Google_Service_SiteVerification_SiteVerificationWebResourceResource');
