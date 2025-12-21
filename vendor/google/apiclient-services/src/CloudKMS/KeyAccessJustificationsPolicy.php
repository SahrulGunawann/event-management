<?php


namespace Google\Service\CloudKMS;

class KeyAccessJustificationsPolicy extends \Google\Collection
{
  protected $collection_key = 'allowedAccessReasons';
  
  public $allowedAccessReasons;

  
  public function setAllowedAccessReasons($allowedAccessReasons)
  {
    $this->allowedAccessReasons = $allowedAccessReasons;
  }
  
  public function getAllowedAccessReasons()
  {
    return $this->allowedAccessReasons;
  }
}


class_alias(KeyAccessJustificationsPolicy::class, 'Google_Service_CloudKMS_KeyAccessJustificationsPolicy');
