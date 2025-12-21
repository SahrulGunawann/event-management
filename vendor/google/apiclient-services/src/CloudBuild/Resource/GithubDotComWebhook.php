<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\CloudbuildEmpty;
use Google\Service\CloudBuild\HttpBody;


class GithubDotComWebhook extends \Google\Service\Resource
{
  
  public function receive(HttpBody $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('receive', [$params], CloudbuildEmpty::class);
  }
}


class_alias(GithubDotComWebhook::class, 'Google_Service_CloudBuild_Resource_GithubDotComWebhook');
