<?php


namespace Google\Service\SASPortalTesting\Resource;

use Google\Service\SASPortalTesting\SasPortalProvisionDeploymentRequest;
use Google\Service\SASPortalTesting\SasPortalProvisionDeploymentResponse;


class Provisioning extends \Google\Service\Resource
{
  
  public function provisionDeployment(SasPortalProvisionDeploymentRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('provisionDeployment', [$params], SasPortalProvisionDeploymentResponse::class);
  }
}


class_alias(Provisioning::class, 'Google_Service_SASPortalTesting_Resource_Provisioning');
