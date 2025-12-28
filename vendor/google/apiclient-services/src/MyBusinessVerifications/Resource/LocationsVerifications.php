<?php


namespace Google\Service\MyBusinessVerifications\Resource;

use Google\Service\MyBusinessVerifications\CompleteVerificationRequest;
use Google\Service\MyBusinessVerifications\CompleteVerificationResponse;
use Google\Service\MyBusinessVerifications\ListVerificationsResponse;


class LocationsVerifications extends \Google\Service\Resource
{
  
  public function complete($name, CompleteVerificationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('complete', [$params], CompleteVerificationResponse::class);
  }
  
  public function listLocationsVerifications($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListVerificationsResponse::class);
  }
}


class_alias(LocationsVerifications::class, 'Google_Service_MyBusinessVerifications_Resource_LocationsVerifications');
