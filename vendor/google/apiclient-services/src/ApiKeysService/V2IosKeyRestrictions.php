<?php


namespace Google\Service\ApiKeysService;

class V2IosKeyRestrictions extends \Google\Collection
{
  protected $collection_key = 'allowedBundleIds';
  
  public $allowedBundleIds;

  
  public function setAllowedBundleIds($allowedBundleIds)
  {
    $this->allowedBundleIds = $allowedBundleIds;
  }
  
  public function getAllowedBundleIds()
  {
    return $this->allowedBundleIds;
  }
}


class_alias(V2IosKeyRestrictions::class, 'Google_Service_ApiKeysService_V2IosKeyRestrictions');
