<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleLongrunningOperation;


class ProjectsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsOperations::class, 'Google_Service_Document_Resource_ProjectsOperations');
