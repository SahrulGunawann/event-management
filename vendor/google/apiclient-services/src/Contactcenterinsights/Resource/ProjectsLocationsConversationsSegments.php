<?php


namespace Google\Service\Contactcenterinsights\Resource;

use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1BulkAnalyzeConversationsRequest;
use Google\Service\Contactcenterinsights\GoogleLongrunningOperation;


class ProjectsLocationsConversationsSegments extends \Google\Service\Resource
{
  
  public function bulkAnalyze($parent, GoogleCloudContactcenterinsightsV1BulkAnalyzeConversationsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('bulkAnalyze', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsConversationsSegments::class, 'Google_Service_Contactcenterinsights_Resource_ProjectsLocationsConversationsSegments');
