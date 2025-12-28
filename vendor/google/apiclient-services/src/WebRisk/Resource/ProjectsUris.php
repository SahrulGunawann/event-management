<?php


namespace Google\Service\WebRisk\Resource;

use Google\Service\WebRisk\GoogleCloudWebriskV1SubmitUriRequest;
use Google\Service\WebRisk\GoogleLongrunningOperation;


class ProjectsUris extends \Google\Service\Resource
{
  
  public function submit($parent, GoogleCloudWebriskV1SubmitUriRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('submit', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsUris::class, 'Google_Service_WebRisk_Resource_ProjectsUris');
