<?php


namespace Google\Service\SASPortalTesting\Resource;

use Google\Service\SASPortalTesting\SasPortalGenerateSecretRequest;
use Google\Service\SASPortalTesting\SasPortalGenerateSecretResponse;
use Google\Service\SASPortalTesting\SasPortalValidateInstallerRequest;
use Google\Service\SASPortalTesting\SasPortalValidateInstallerResponse;


class Installer extends \Google\Service\Resource
{
  
  public function generateSecret(SasPortalGenerateSecretRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generateSecret', [$params], SasPortalGenerateSecretResponse::class);
  }
  
  public function validate(SasPortalValidateInstallerRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('validate', [$params], SasPortalValidateInstallerResponse::class);
  }
}


class_alias(Installer::class, 'Google_Service_SASPortalTesting_Resource_Installer');
