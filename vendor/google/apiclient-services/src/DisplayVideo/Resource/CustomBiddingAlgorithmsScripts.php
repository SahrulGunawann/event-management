<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\CustomBiddingScript;
use Google\Service\DisplayVideo\ListCustomBiddingScriptsResponse;


class CustomBiddingAlgorithmsScripts extends \Google\Service\Resource
{
  
  public function create($customBiddingAlgorithmId, CustomBiddingScript $postBody, $optParams = [])
  {
    $params = ['customBiddingAlgorithmId' => $customBiddingAlgorithmId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CustomBiddingScript::class);
  }
  
  public function get($customBiddingAlgorithmId, $customBiddingScriptId, $optParams = [])
  {
    $params = ['customBiddingAlgorithmId' => $customBiddingAlgorithmId, 'customBiddingScriptId' => $customBiddingScriptId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CustomBiddingScript::class);
  }
  
  public function listCustomBiddingAlgorithmsScripts($customBiddingAlgorithmId, $optParams = [])
  {
    $params = ['customBiddingAlgorithmId' => $customBiddingAlgorithmId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCustomBiddingScriptsResponse::class);
  }
}


class_alias(CustomBiddingAlgorithmsScripts::class, 'Google_Service_DisplayVideo_Resource_CustomBiddingAlgorithmsScripts');
