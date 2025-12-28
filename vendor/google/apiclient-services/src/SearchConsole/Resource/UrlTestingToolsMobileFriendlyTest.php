<?php


namespace Google\Service\SearchConsole\Resource;

use Google\Service\SearchConsole\RunMobileFriendlyTestRequest;
use Google\Service\SearchConsole\RunMobileFriendlyTestResponse;


class UrlTestingToolsMobileFriendlyTest extends \Google\Service\Resource
{
  
  public function run(RunMobileFriendlyTestRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('run', [$params], RunMobileFriendlyTestResponse::class);
  }
}


class_alias(UrlTestingToolsMobileFriendlyTest::class, 'Google_Service_SearchConsole_Resource_UrlTestingToolsMobileFriendlyTest');
