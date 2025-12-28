<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1OrganizationProjectMapping extends \Google\Collection
{
  protected $collection_key = 'projectIds';
  
  public $location;
  
  public $organization;
  
  public $projectId;
  
  public $projectIds;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setProjectIds($projectIds)
  {
    $this->projectIds = $projectIds;
  }
  
  public function getProjectIds()
  {
    return $this->projectIds;
  }
}


class_alias(GoogleCloudApigeeV1OrganizationProjectMapping::class, 'Google_Service_Apigee_GoogleCloudApigeeV1OrganizationProjectMapping');
