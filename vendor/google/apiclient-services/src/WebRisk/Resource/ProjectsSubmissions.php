<?php


namespace Google\Service\WebRisk\Resource;

use Google\Service\WebRisk\GoogleCloudWebriskV1Submission;


class ProjectsSubmissions extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudWebriskV1Submission $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudWebriskV1Submission::class);
  }
}


class_alias(ProjectsSubmissions::class, 'Google_Service_WebRisk_Resource_ProjectsSubmissions');
