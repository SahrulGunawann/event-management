<?php


namespace Google\Service\AdMob\Resource;

use Google\Service\AdMob\GenerateMediationReportRequest;
use Google\Service\AdMob\GenerateMediationReportResponse;


class AccountsMediationReport extends \Google\Service\Resource
{
  
  public function generate($parent, GenerateMediationReportRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], GenerateMediationReportResponse::class);
  }
}


class_alias(AccountsMediationReport::class, 'Google_Service_AdMob_Resource_AccountsMediationReport');
