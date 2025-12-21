<?php


namespace Google\Service\Cloudbilling\Resource;

use Google\Service\Cloudbilling\ListProjectBillingInfoResponse;


class BillingAccountsProjects extends \Google\Service\Resource
{
  
  public function listBillingAccountsProjects($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListProjectBillingInfoResponse::class);
  }
}


class_alias(BillingAccountsProjects::class, 'Google_Service_Cloudbilling_Resource_BillingAccountsProjects');
