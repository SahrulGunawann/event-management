<?php


namespace Google\Service\RealTimeBidding\Resource;

use Google\Service\RealTimeBidding\ActivatePretargetingConfigRequest;
use Google\Service\RealTimeBidding\AddTargetedAppsRequest;
use Google\Service\RealTimeBidding\AddTargetedPublishersRequest;
use Google\Service\RealTimeBidding\AddTargetedSitesRequest;
use Google\Service\RealTimeBidding\ListPretargetingConfigsResponse;
use Google\Service\RealTimeBidding\PretargetingConfig;
use Google\Service\RealTimeBidding\RealtimebiddingEmpty;
use Google\Service\RealTimeBidding\RemoveTargetedAppsRequest;
use Google\Service\RealTimeBidding\RemoveTargetedPublishersRequest;
use Google\Service\RealTimeBidding\RemoveTargetedSitesRequest;
use Google\Service\RealTimeBidding\SuspendPretargetingConfigRequest;


class BiddersPretargetingConfigs extends \Google\Service\Resource
{
  
  public function activate($name, ActivatePretargetingConfigRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('activate', [$params], PretargetingConfig::class);
  }
  
  public function addTargetedApps($pretargetingConfig, AddTargetedAppsRequest $postBody, $optParams = [])
  {
    $params = ['pretargetingConfig' => $pretargetingConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addTargetedApps', [$params], PretargetingConfig::class);
  }
  
  public function addTargetedPublishers($pretargetingConfig, AddTargetedPublishersRequest $postBody, $optParams = [])
  {
    $params = ['pretargetingConfig' => $pretargetingConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addTargetedPublishers', [$params], PretargetingConfig::class);
  }
  
  public function addTargetedSites($pretargetingConfig, AddTargetedSitesRequest $postBody, $optParams = [])
  {
    $params = ['pretargetingConfig' => $pretargetingConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addTargetedSites', [$params], PretargetingConfig::class);
  }
  
  public function create($parent, PretargetingConfig $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], PretargetingConfig::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], RealtimebiddingEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PretargetingConfig::class);
  }
  
  public function listBiddersPretargetingConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPretargetingConfigsResponse::class);
  }
  
  public function patch($name, PretargetingConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], PretargetingConfig::class);
  }
  
  public function removeTargetedApps($pretargetingConfig, RemoveTargetedAppsRequest $postBody, $optParams = [])
  {
    $params = ['pretargetingConfig' => $pretargetingConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeTargetedApps', [$params], PretargetingConfig::class);
  }
  
  public function removeTargetedPublishers($pretargetingConfig, RemoveTargetedPublishersRequest $postBody, $optParams = [])
  {
    $params = ['pretargetingConfig' => $pretargetingConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeTargetedPublishers', [$params], PretargetingConfig::class);
  }
  
  public function removeTargetedSites($pretargetingConfig, RemoveTargetedSitesRequest $postBody, $optParams = [])
  {
    $params = ['pretargetingConfig' => $pretargetingConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeTargetedSites', [$params], PretargetingConfig::class);
  }
  
  public function suspend($name, SuspendPretargetingConfigRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('suspend', [$params], PretargetingConfig::class);
  }
}


class_alias(BiddersPretargetingConfigs::class, 'Google_Service_RealTimeBidding_Resource_BiddersPretargetingConfigs');
