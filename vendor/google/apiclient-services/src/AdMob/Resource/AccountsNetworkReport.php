<?php


namespace Google\Service\AdMob\Resource;

use Google\Service\AdMob\GenerateNetworkReportRequest;
use Google\Service\AdMob\GenerateNetworkReportResponse;


class AccountsNetworkReport extends \Google\Service\Resource
{
  
  public function generate($parent, GenerateNetworkReportRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], GenerateNetworkReportResponse::class);
  }
}


class_alias(AccountsNetworkReport::class, 'Google_Service_AdMob_Resource_AccountsNetworkReport');
