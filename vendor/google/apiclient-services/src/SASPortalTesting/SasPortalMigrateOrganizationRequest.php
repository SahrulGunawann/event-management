<?php


namespace Google\Service\SASPortalTesting;

class SasPortalMigrateOrganizationRequest extends \Google\Model
{
  
  public $organizationId;

  
  public function setOrganizationId($organizationId)
  {
    $this->organizationId = $organizationId;
  }
  
  public function getOrganizationId()
  {
    return $this->organizationId;
  }
}


class_alias(SasPortalMigrateOrganizationRequest::class, 'Google_Service_SASPortalTesting_SasPortalMigrateOrganizationRequest');
