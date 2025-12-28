<?php


namespace Google\Service\RecommendationsAI\Resource;

use Google\Service\RecommendationsAI\GoogleCloudRecommendationengineV1beta1PredictRequest;
use Google\Service\RecommendationsAI\GoogleCloudRecommendationengineV1beta1PredictResponse;


class ProjectsLocationsCatalogsEventStoresPlacements extends \Google\Service\Resource
{
  
  public function predict($name, GoogleCloudRecommendationengineV1beta1PredictRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('predict', [$params], GoogleCloudRecommendationengineV1beta1PredictResponse::class);
  }
}


class_alias(ProjectsLocationsCatalogsEventStoresPlacements::class, 'Google_Service_RecommendationsAI_Resource_ProjectsLocationsCatalogsEventStoresPlacements');
