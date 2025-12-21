<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\ThirdPartyLink;
use Google\Service\YouTube\ThirdPartyLinkListResponse;


class ThirdPartyLinks extends \Google\Service\Resource
{
  
  public function delete($linkingToken, $type, $optParams = [])
  {
    $params = ['linkingToken' => $linkingToken, 'type' => $type];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, ThirdPartyLink $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ThirdPartyLink::class);
  }
  
  public function listThirdPartyLinks($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ThirdPartyLinkListResponse::class);
  }
  
  public function update($part, ThirdPartyLink $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ThirdPartyLink::class);
  }
}


class_alias(ThirdPartyLinks::class, 'Google_Service_YouTube_Resource_ThirdPartyLinks');
