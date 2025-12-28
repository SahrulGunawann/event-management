<?php


namespace Google\Service\ApiKeysService;

class V2BrowserKeyRestrictions extends \Google\Collection
{
  protected $collection_key = 'allowedReferrers';
  
  public $allowedReferrers;

  
  public function setAllowedReferrers($allowedReferrers)
  {
    $this->allowedReferrers = $allowedReferrers;
  }
  
  public function getAllowedReferrers()
  {
    return $this->allowedReferrers;
  }
}


class_alias(V2BrowserKeyRestrictions::class, 'Google_Service_ApiKeysService_V2BrowserKeyRestrictions');
