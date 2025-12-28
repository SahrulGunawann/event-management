<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1AdjustDeveloperBalanceRequest;
use Google\Service\Apigee\GoogleCloudApigeeV1CreditDeveloperBalanceRequest;
use Google\Service\Apigee\GoogleCloudApigeeV1DeveloperBalance;


class OrganizationsDevelopersBalance extends \Google\Service\Resource
{
  
  public function adjust($name, GoogleCloudApigeeV1AdjustDeveloperBalanceRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('adjust', [$params], GoogleCloudApigeeV1DeveloperBalance::class);
  }
  
  public function credit($name, GoogleCloudApigeeV1CreditDeveloperBalanceRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('credit', [$params], GoogleCloudApigeeV1DeveloperBalance::class);
  }
}


class_alias(OrganizationsDevelopersBalance::class, 'Google_Service_Apigee_Resource_OrganizationsDevelopersBalance');
