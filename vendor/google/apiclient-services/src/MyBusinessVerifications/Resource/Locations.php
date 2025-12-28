<?php


namespace Google\Service\MyBusinessVerifications\Resource;

use Google\Service\MyBusinessVerifications\FetchVerificationOptionsRequest;
use Google\Service\MyBusinessVerifications\FetchVerificationOptionsResponse;
use Google\Service\MyBusinessVerifications\VerifyLocationRequest;
use Google\Service\MyBusinessVerifications\VerifyLocationResponse;
use Google\Service\MyBusinessVerifications\VoiceOfMerchantState;


class Locations extends \Google\Service\Resource
{
  
  public function fetchVerificationOptions($location, FetchVerificationOptionsRequest $postBody, $optParams = [])
  {
    $params = ['location' => $location, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('fetchVerificationOptions', [$params], FetchVerificationOptionsResponse::class);
  }
  
  public function getVoiceOfMerchantState($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getVoiceOfMerchantState', [$params], VoiceOfMerchantState::class);
  }
  
  public function verify($name, VerifyLocationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('verify', [$params], VerifyLocationResponse::class);
  }
}


class_alias(Locations::class, 'Google_Service_MyBusinessVerifications_Resource_Locations');
