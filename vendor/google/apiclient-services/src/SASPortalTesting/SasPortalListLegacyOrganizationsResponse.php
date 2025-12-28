<?php


namespace Google\Service\SASPortalTesting;

class SasPortalListLegacyOrganizationsResponse extends \Google\Collection
{
  protected $collection_key = 'organizations';
  protected $organizationsType = SasPortalOrganization::class;
  protected $organizationsDataType = 'array';

  
  public function setOrganizations($organizations)
  {
    $this->organizations = $organizations;
  }
  
  public function getOrganizations()
  {
    return $this->organizations;
  }
}


class_alias(SasPortalListLegacyOrganizationsResponse::class, 'Google_Service_SASPortalTesting_SasPortalListLegacyOrganizationsResponse');
