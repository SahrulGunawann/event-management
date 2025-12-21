<?php


namespace Google\Service\Slides\Resource;

use Google\Service\Slides\BatchUpdatePresentationRequest;
use Google\Service\Slides\BatchUpdatePresentationResponse;
use Google\Service\Slides\Presentation;


class Presentations extends \Google\Service\Resource
{
  
  public function batchUpdate($presentationId, BatchUpdatePresentationRequest $postBody, $optParams = [])
  {
    $params = ['presentationId' => $presentationId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdatePresentationResponse::class);
  }
  
  public function create(Presentation $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Presentation::class);
  }
  
  public function get($presentationId, $optParams = [])
  {
    $params = ['presentationId' => $presentationId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Presentation::class);
  }
}


class_alias(Presentations::class, 'Google_Service_Slides_Resource_Presentations');
