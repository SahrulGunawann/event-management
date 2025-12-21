<?php


namespace Google\Service\PagespeedInsights\Resource;

use Google\Service\PagespeedInsights\PagespeedApiPagespeedResponseV5;


class Pagespeedapi extends \Google\Service\Resource
{
  
  public function runpagespeed($url, $optParams = [])
  {
    $params = ['url' => $url];
    $params = array_merge($params, $optParams);
    return $this->call('runpagespeed', [$params], PagespeedApiPagespeedResponseV5::class);
  }
}


class_alias(Pagespeedapi::class, 'Google_Service_PagespeedInsights_Resource_Pagespeedapi');
