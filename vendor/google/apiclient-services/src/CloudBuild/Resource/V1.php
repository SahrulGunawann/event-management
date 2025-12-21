<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\CloudbuildEmpty;
use Google\Service\CloudBuild\HttpBody;


class V1 extends \Google\Service\Resource
{
  
  public function webhook(HttpBody $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('webhook', [$params], CloudbuildEmpty::class);
  }
}


class_alias(V1::class, 'Google_Service_CloudBuild_Resource_V1');
