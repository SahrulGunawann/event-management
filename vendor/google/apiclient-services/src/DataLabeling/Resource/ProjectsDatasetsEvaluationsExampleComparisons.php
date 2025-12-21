<?php


namespace Google\Service\DataLabeling\Resource;

use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1SearchExampleComparisonsRequest;
use Google\Service\DataLabeling\GoogleCloudDatalabelingV1beta1SearchExampleComparisonsResponse;


class ProjectsDatasetsEvaluationsExampleComparisons extends \Google\Service\Resource
{
  
  public function search($parent, GoogleCloudDatalabelingV1beta1SearchExampleComparisonsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleCloudDatalabelingV1beta1SearchExampleComparisonsResponse::class);
  }
}


class_alias(ProjectsDatasetsEvaluationsExampleComparisons::class, 'Google_Service_DataLabeling_Resource_ProjectsDatasetsEvaluationsExampleComparisons');
