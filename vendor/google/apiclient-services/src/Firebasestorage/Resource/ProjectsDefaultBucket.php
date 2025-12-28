<?php


namespace Google\Service\Firebasestorage\Resource;

use Google\Service\Firebasestorage\DefaultBucket;


class ProjectsDefaultBucket extends \Google\Service\Resource
{
  
  public function create($parent, DefaultBucket $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], DefaultBucket::class);
  }
}


class_alias(ProjectsDefaultBucket::class, 'Google_Service_Firebasestorage_Resource_ProjectsDefaultBucket');
