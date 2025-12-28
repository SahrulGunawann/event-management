<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\CustomBiddingAlgorithm;
use Google\Service\DisplayVideo\CustomBiddingAlgorithmRulesRef;
use Google\Service\DisplayVideo\CustomBiddingScriptRef;
use Google\Service\DisplayVideo\ListCustomBiddingAlgorithmsResponse;


class CustomBiddingAlgorithms extends \Google\Service\Resource
{
  
  public function create(CustomBiddingAlgorithm $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CustomBiddingAlgorithm::class);
  }
  
  public function get($customBiddingAlgorithmId, $optParams = [])
  {
    $params = ['customBiddingAlgorithmId' => $customBiddingAlgorithmId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomBiddingAlgorithm::class);
  }
  
  public function listCustomBiddingAlgorithms($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCustomBiddingAlgorithmsResponse::class);
  }
  
  public function patch($customBiddingAlgorithmId, CustomBiddingAlgorithm $postBody, $optParams = [])
  {
    $params = ['customBiddingAlgorithmId' => $customBiddingAlgorithmId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CustomBiddingAlgorithm::class);
  }
  
  public function uploadRules($customBiddingAlgorithmId, $optParams = [])
  {
    $params = ['customBiddingAlgorithmId' => $customBiddingAlgorithmId];
    $params = array_merge($params, $optParams);
    return $this->call('uploadRules', [$params], CustomBiddingAlgorithmRulesRef::class);
  }
  
  public function uploadScript($customBiddingAlgorithmId, $optParams = [])
  {
    $params = ['customBiddingAlgorithmId' => $customBiddingAlgorithmId];
    $params = array_merge($params, $optParams);
    return $this->call('uploadScript', [$params], CustomBiddingScriptRef::class);
  }
}


class_alias(CustomBiddingAlgorithms::class, 'Google_Service_DisplayVideo_Resource_CustomBiddingAlgorithms');
