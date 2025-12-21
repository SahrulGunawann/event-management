<?php


namespace Google\Service\BinaryAuthorization\Resource;

use Google\Service\BinaryAuthorization\EvaluateGkePolicyRequest;
use Google\Service\BinaryAuthorization\EvaluateGkePolicyResponse;


class ProjectsPlatformsGkePolicies extends \Google\Service\Resource
{
  
  public function evaluate($name, EvaluateGkePolicyRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('evaluate', [$params], EvaluateGkePolicyResponse::class);
  }
}


class_alias(ProjectsPlatformsGkePolicies::class, 'Google_Service_BinaryAuthorization_Resource_ProjectsPlatformsGkePolicies');
