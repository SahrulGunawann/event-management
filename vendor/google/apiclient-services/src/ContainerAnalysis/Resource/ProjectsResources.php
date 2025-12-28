<?php


namespace Google\Service\ContainerAnalysis\Resource;

use Google\Service\ContainerAnalysis\ExportSBOMRequest;
use Google\Service\ContainerAnalysis\ExportSBOMResponse;


class ProjectsResources extends \Google\Service\Resource
{
  
  public function exportSBOM($name, ExportSBOMRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('exportSBOM', [$params], ExportSBOMResponse::class);
  }
}


class_alias(ProjectsResources::class, 'Google_Service_ContainerAnalysis_Resource_ProjectsResources');
