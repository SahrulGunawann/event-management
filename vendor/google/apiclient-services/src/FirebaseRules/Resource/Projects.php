<?php


namespace Google\Service\FirebaseRules\Resource;

use Google\Service\FirebaseRules\TestRulesetRequest;
use Google\Service\FirebaseRules\TestRulesetResponse;


class Projects extends \Google\Service\Resource
{
  
  public function test($name, TestRulesetRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('test', [$params], TestRulesetResponse::class);
  }
}


class_alias(Projects::class, 'Google_Service_FirebaseRules_Resource_Projects');
