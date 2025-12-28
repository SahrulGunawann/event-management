<?php


namespace Google\Service\SecurityPosture\Resource;

use Google\Service\SecurityPosture\CreateIaCValidationReportRequest;
use Google\Service\SecurityPosture\ListReportsResponse;
use Google\Service\SecurityPosture\Operation;
use Google\Service\SecurityPosture\Report;


class OrganizationsLocationsReports extends \Google\Service\Resource
{
  
  public function createIaCValidationReport($parent, CreateIaCValidationReportRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createIaCValidationReport', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Report::class);
  }
  
  public function listOrganizationsLocationsReports($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReportsResponse::class);
  }
}


class_alias(OrganizationsLocationsReports::class, 'Google_Service_SecurityPosture_Resource_OrganizationsLocationsReports');
