<?php


namespace Google\Service\Cloudbilling\Resource;

use Google\Service\Cloudbilling\ProjectBillingInfo;


class Projects extends \Google\Service\Resource
{
  
  public function getBillingInfo($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getBillingInfo', [$params], ProjectBillingInfo::class);
  }
  
  public function updateBillingInfo($name, ProjectBillingInfo $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateBillingInfo', [$params], ProjectBillingInfo::class);
  }
}


class_alias(Projects::class, 'Google_Service_Cloudbilling_Resource_Projects');
