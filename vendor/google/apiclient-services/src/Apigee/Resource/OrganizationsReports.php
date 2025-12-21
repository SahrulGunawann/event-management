<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1CustomReport;
use Google\Service\Apigee\GoogleCloudApigeeV1DeleteCustomReportResponse;
use Google\Service\Apigee\GoogleCloudApigeeV1ListCustomReportsResponse;


class OrganizationsReports extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudApigeeV1CustomReport $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudApigeeV1CustomReport::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleCloudApigeeV1DeleteCustomReportResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApigeeV1CustomReport::class);
  }
  
  public function listOrganizationsReports($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListCustomReportsResponse::class);
  }
  
  public function update($name, GoogleCloudApigeeV1CustomReport $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GoogleCloudApigeeV1CustomReport::class);
  }
}


class_alias(OrganizationsReports::class, 'Google_Service_Apigee_Resource_OrganizationsReports');
