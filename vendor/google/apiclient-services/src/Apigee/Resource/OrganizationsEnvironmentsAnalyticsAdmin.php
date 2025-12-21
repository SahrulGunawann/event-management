<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1Schema;


class OrganizationsEnvironmentsAnalyticsAdmin extends \Google\Service\Resource
{
  
  public function getSchemav2($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getSchemav2', [$params], GoogleCloudApigeeV1Schema::class);
  }
}


class_alias(OrganizationsEnvironmentsAnalyticsAdmin::class, 'Google_Service_Apigee_Resource_OrganizationsEnvironmentsAnalyticsAdmin');
