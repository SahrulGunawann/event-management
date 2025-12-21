<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleCloudDocumentaiV1Evaluation;
use Google\Service\Document\GoogleCloudDocumentaiV1ListEvaluationsResponse;


class ProjectsLocationsProcessorsProcessorVersionsEvaluations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDocumentaiV1Evaluation::class);
  }
  
  public function listProjectsLocationsProcessorsProcessorVersionsEvaluations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDocumentaiV1ListEvaluationsResponse::class);
  }
}


class_alias(ProjectsLocationsProcessorsProcessorVersionsEvaluations::class, 'Google_Service_Document_Resource_ProjectsLocationsProcessorsProcessorVersionsEvaluations');
