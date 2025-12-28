<?php


namespace Google\Service\FirebaseDynamicLinks\Resource;

use Google\Service\FirebaseDynamicLinks\CreateManagedShortLinkRequest;
use Google\Service\FirebaseDynamicLinks\CreateManagedShortLinkResponse;


class ManagedShortLinks extends \Google\Service\Resource
{
  
  public function create(CreateManagedShortLinkRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CreateManagedShortLinkResponse::class);
  }
}


class_alias(ManagedShortLinks::class, 'Google_Service_FirebaseDynamicLinks_Resource_ManagedShortLinks');
