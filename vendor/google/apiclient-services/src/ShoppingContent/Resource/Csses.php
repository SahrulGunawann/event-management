<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\Css;
use Google\Service\ShoppingContent\LabelIds;
use Google\Service\ShoppingContent\ListCssesResponse;


class Csses extends \Google\Service\Resource
{
  
  public function get($cssGroupId, $cssDomainId, $optParams = [])
  {
    $params = ['cssGroupId' => $cssGroupId, 'cssDomainId' => $cssDomainId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Css::class);
  }
  
  public function listCsses($cssGroupId, $optParams = [])
  {
    $params = ['cssGroupId' => $cssGroupId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCssesResponse::class);
  }
  
  public function updatelabels($cssGroupId, $cssDomainId, LabelIds $postBody, $optParams = [])
  {
    $params = ['cssGroupId' => $cssGroupId, 'cssDomainId' => $cssDomainId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updatelabels', [$params], Css::class);
  }
}


class_alias(Csses::class, 'Google_Service_ShoppingContent_Resource_Csses');
