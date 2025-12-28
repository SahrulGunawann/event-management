<?php


namespace Google\Service\ApiKeysService;

class V2AndroidKeyRestrictions extends \Google\Collection
{
  protected $collection_key = 'allowedApplications';
  protected $allowedApplicationsType = V2AndroidApplication::class;
  protected $allowedApplicationsDataType = 'array';

  
  public function setAllowedApplications($allowedApplications)
  {
    $this->allowedApplications = $allowedApplications;
  }
  
  public function getAllowedApplications()
  {
    return $this->allowedApplications;
  }
}


class_alias(V2AndroidKeyRestrictions::class, 'Google_Service_ApiKeysService_V2AndroidKeyRestrictions');
