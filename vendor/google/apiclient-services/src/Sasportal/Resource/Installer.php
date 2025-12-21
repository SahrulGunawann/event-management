<?php


namespace Google\Service\Sasportal\Resource;

use Google\Service\Sasportal\SasPortalGenerateSecretRequest;
use Google\Service\Sasportal\SasPortalGenerateSecretResponse;
use Google\Service\Sasportal\SasPortalValidateInstallerRequest;
use Google\Service\Sasportal\SasPortalValidateInstallerResponse;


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


class_alias(Installer::class, 'Google_Service_Sasportal_Resource_Installer');
