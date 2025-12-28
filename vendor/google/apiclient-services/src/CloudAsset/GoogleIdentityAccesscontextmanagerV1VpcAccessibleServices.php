<?php


namespace Google\Service\CloudAsset;

class GoogleIdentityAccesscontextmanagerV1VpcAccessibleServices extends \Google\Collection
{
  protected $collection_key = 'allowedServices';
  
  public $allowedServices;
  
  public $enableRestriction;

  
  public function setAllowedServices($allowedServices)
  {
    $this->allowedServices = $allowedServices;
  }
  
  public function getAllowedServices()
  {
    return $this->allowedServices;
  }
  
  public function setEnableRestriction($enableRestriction)
  {
    $this->enableRestriction = $enableRestriction;
  }
  
  public function getEnableRestriction()
  {
    return $this->enableRestriction;
  }
}


class_alias(GoogleIdentityAccesscontextmanagerV1VpcAccessibleServices::class, 'Google_Service_CloudAsset_GoogleIdentityAccesscontextmanagerV1VpcAccessibleServices');
