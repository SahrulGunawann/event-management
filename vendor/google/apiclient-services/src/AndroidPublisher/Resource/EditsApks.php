<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\Apk;
use Google\Service\AndroidPublisher\ApksAddExternallyHostedRequest;
use Google\Service\AndroidPublisher\ApksAddExternallyHostedResponse;
use Google\Service\AndroidPublisher\ApksListResponse;


class EditsApks extends \Google\Service\Resource
{
  
  public function addexternallyhosted($packageName, $editId, ApksAddExternallyHostedRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addexternallyhosted', [$params], ApksAddExternallyHostedResponse::class);
  }
  
  public function listEditsApks($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ApksListResponse::class);
  }
  
  public function upload($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], Apk::class);
  }
}


class_alias(EditsApks::class, 'Google_Service_AndroidPublisher_Resource_EditsApks');
