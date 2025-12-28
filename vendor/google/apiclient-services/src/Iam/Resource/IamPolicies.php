<?php


namespace Google\Service\Iam\Resource;

use Google\Service\Iam\LintPolicyRequest;
use Google\Service\Iam\LintPolicyResponse;
use Google\Service\Iam\QueryAuditableServicesRequest;
use Google\Service\Iam\QueryAuditableServicesResponse;


class IamPolicies extends \Google\Service\Resource
{
  
  public function lintPolicy(LintPolicyRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lintPolicy', [$params], LintPolicyResponse::class);
  }
  
  public function queryAuditableServices(QueryAuditableServicesRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('queryAuditableServices', [$params], QueryAuditableServicesResponse::class);
  }
}


class_alias(IamPolicies::class, 'Google_Service_Iam_Resource_IamPolicies');
