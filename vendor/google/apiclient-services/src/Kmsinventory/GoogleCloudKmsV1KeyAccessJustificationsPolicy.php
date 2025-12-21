<?php


namespace Google\Service\Kmsinventory;

class GoogleCloudKmsV1KeyAccessJustificationsPolicy extends \Google\Collection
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


class_alias(GoogleCloudKmsV1KeyAccessJustificationsPolicy::class, 'Google_Service_Kmsinventory_GoogleCloudKmsV1KeyAccessJustificationsPolicy');
