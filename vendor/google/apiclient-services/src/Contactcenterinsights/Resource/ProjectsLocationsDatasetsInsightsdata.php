<?php


namespace Google\Service\Contactcenterinsights\Resource;

use Google\Service\Contactcenterinsights\GoogleCloudContactcenterinsightsV1ExportInsightsDataRequest;
use Google\Service\Contactcenterinsights\GoogleLongrunningOperation;


class ProjectsLocationsDatasetsInsightsdata extends \Google\Service\Resource
{
  
  public function export($parent, GoogleCloudContactcenterinsightsV1ExportInsightsDataRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('export', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsDatasetsInsightsdata::class, 'Google_Service_Contactcenterinsights_Resource_ProjectsLocationsDatasetsInsightsdata');
