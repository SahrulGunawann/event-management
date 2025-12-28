<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1SetAddonEnablementRequest;
use Google\Service\Apigee\GoogleLongrunningOperation;


class OrganizationsEnvironmentsAddonsConfig extends \Google\Service\Resource
{
  
  public function setAddonEnablement($name, GoogleCloudApigeeV1SetAddonEnablementRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setAddonEnablement', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(OrganizationsEnvironmentsAddonsConfig::class, 'Google_Service_Apigee_Resource_OrganizationsEnvironmentsAddonsConfig');
