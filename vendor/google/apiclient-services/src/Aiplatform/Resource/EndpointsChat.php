<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleApiHttpBody;


class EndpointsChat extends \Google\Service\Resource
{
  
  public function completions($endpoint, GoogleApiHttpBody $postBody, $optParams = [])
  {
    $params = ['endpoint' => $endpoint, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('completions', [$params], GoogleApiHttpBody::class);
  }
}


class_alias(EndpointsChat::class, 'Google_Service_Aiplatform_Resource_EndpointsChat');
