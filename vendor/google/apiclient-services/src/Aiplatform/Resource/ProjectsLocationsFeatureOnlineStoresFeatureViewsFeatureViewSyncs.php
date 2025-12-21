<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1FeatureViewSync;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListFeatureViewSyncsResponse;


class ProjectsLocationsFeatureOnlineStoresFeatureViewsFeatureViewSyncs extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1FeatureViewSync::class);
  }
  
  public function listProjectsLocationsFeatureOnlineStoresFeatureViewsFeatureViewSyncs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListFeatureViewSyncsResponse::class);
  }
}


class_alias(ProjectsLocationsFeatureOnlineStoresFeatureViewsFeatureViewSyncs::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsFeatureOnlineStoresFeatureViewsFeatureViewSyncs');
