<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequest;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponse;


class ProjectsLocationsCollectionsDataStoresCompletionConfig extends \Google\Service\Resource
{
  
  public function completeQuery($completionConfig, GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequest $postBody, $optParams = [])
  {
    $params = ['completionConfig' => $completionConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('completeQuery', [$params], GoogleCloudDiscoveryengineV1AdvancedCompleteQueryResponse::class);
  }
}


class_alias(ProjectsLocationsCollectionsDataStoresCompletionConfig::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsCollectionsDataStoresCompletionConfig');
