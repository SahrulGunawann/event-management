<?php


namespace Google\Service\Compute;

class ProjectsListXpnHostsRequest extends \Google\Model
{
  
  public $organization;

  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
}


class_alias(ProjectsListXpnHostsRequest::class, 'Google_Service_Compute_ProjectsListXpnHostsRequest');
