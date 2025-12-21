<?php


namespace Google\Service\AndroidManagement\Resource;

use Google\Service\AndroidManagement\SignupUrl;


class SignupUrls extends \Google\Service\Resource
{
  
  public function create($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], SignupUrl::class);
  }
}


class_alias(SignupUrls::class, 'Google_Service_AndroidManagement_Resource_SignupUrls');
