<?php


namespace Google\Service\FirebaseDynamicLinks\Resource;

use Google\Service\FirebaseDynamicLinks\CreateShortDynamicLinkRequest;
use Google\Service\FirebaseDynamicLinks\CreateShortDynamicLinkResponse;


class ShortLinks extends \Google\Service\Resource
{
  
  public function create(CreateShortDynamicLinkRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CreateShortDynamicLinkResponse::class);
  }
}


class_alias(ShortLinks::class, 'Google_Service_FirebaseDynamicLinks_Resource_ShortLinks');
