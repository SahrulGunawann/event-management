<?php


namespace Google\Service\Baremetalsolution\Resource;

use Google\Service\Baremetalsolution\ListProvisioningQuotasResponse;


class ProjectsLocationsProvisioningQuotas extends \Google\Service\Resource
{
  
  public function listProjectsLocationsProvisioningQuotas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListProvisioningQuotasResponse::class);
  }
}


class_alias(ProjectsLocationsProvisioningQuotas::class, 'Google_Service_Baremetalsolution_Resource_ProjectsLocationsProvisioningQuotas');
