<?php


namespace Google\Service\ApiKeysService;

class V2ServerKeyRestrictions extends \Google\Collection
{
  protected $collection_key = 'allowedIps';
  
  public $allowedIps;

  
  public function setAllowedIps($allowedIps)
  {
    $this->allowedIps = $allowedIps;
  }
  
  public function getAllowedIps()
  {
    return $this->allowedIps;
  }
}


class_alias(V2ServerKeyRestrictions::class, 'Google_Service_ApiKeysService_V2ServerKeyRestrictions');
