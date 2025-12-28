<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\CloudbuildEmpty;
use Google\Service\CloudBuild\HttpBody;


class Locations extends \Google\Service\Resource
{
  
  public function regionalWebhook($location, HttpBody $postBody, $optParams = [])
  {
    $params = ['location' => $location, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('regionalWebhook', [$params], CloudbuildEmpty::class);
  }
}


class_alias(Locations::class, 'Google_Service_CloudBuild_Resource_Locations');
