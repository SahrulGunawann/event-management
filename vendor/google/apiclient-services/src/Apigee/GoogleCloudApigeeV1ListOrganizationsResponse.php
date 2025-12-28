<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListOrganizationsResponse extends \Google\Collection
{
  protected $collection_key = 'organizations';
  protected $organizationsType = GoogleCloudApigeeV1OrganizationProjectMapping::class;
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


class_alias(GoogleCloudApigeeV1ListOrganizationsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListOrganizationsResponse');
