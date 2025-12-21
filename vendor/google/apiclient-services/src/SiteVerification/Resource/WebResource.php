<?php


namespace Google\Service\SiteVerification\Resource;

use Google\Service\SiteVerification\SiteVerificationWebResourceGettokenRequest;
use Google\Service\SiteVerification\SiteVerificationWebResourceGettokenResponse;
use Google\Service\SiteVerification\SiteVerificationWebResourceListResponse;
use Google\Service\SiteVerification\SiteVerificationWebResourceResource;


class WebResource extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SiteVerificationWebResourceResource::class);
  }
  
  public function getToken(SiteVerificationWebResourceGettokenRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('getToken', [$params], SiteVerificationWebResourceGettokenResponse::class);
  }
  
  public function insert($verificationMethod, SiteVerificationWebResourceResource $postBody, $optParams = [])
  {
    $params = ['verificationMethod' => $verificationMethod, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], SiteVerificationWebResourceResource::class);
  }
  
  public function listWebResource($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SiteVerificationWebResourceListResponse::class);
  }
  
  public function patch($id, SiteVerificationWebResourceResource $postBody, $optParams = [])
  {
    $params = ['id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], SiteVerificationWebResourceResource::class);
  }
  
  public function update($id, SiteVerificationWebResourceResource $postBody, $optParams = [])
  {
    $params = ['id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], SiteVerificationWebResourceResource::class);
  }
}


class_alias(WebResource::class, 'Google_Service_SiteVerification_Resource_WebResource');
