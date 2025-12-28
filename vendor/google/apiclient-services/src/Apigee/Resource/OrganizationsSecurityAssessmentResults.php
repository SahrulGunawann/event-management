<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequest;
use Google\Service\Apigee\GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsResponse;


class OrganizationsSecurityAssessmentResults extends \Google\Service\Resource
{
  
  public function batchCompute($name, GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchCompute', [$params], GoogleCloudApigeeV1BatchComputeSecurityAssessmentResultsResponse::class);
  }
}


class_alias(OrganizationsSecurityAssessmentResults::class, 'Google_Service_Apigee_Resource_OrganizationsSecurityAssessmentResults');
