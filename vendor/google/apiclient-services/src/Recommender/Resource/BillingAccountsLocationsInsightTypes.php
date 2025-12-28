<?php


namespace Google\Service\Recommender\Resource;

use Google\Service\Recommender\GoogleCloudRecommenderV1InsightTypeConfig;


class BillingAccountsLocationsInsightTypes extends \Google\Service\Resource
{
  
  public function getConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getConfig', [$params], GoogleCloudRecommenderV1InsightTypeConfig::class);
  }
  
  public function updateConfig($name, GoogleCloudRecommenderV1InsightTypeConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateConfig', [$params], GoogleCloudRecommenderV1InsightTypeConfig::class);
  }
}


class_alias(BillingAccountsLocationsInsightTypes::class, 'Google_Service_Recommender_Resource_BillingAccountsLocationsInsightTypes');
