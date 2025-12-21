<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ConversionSource;
use Google\Service\ShoppingContent\ListConversionSourcesResponse;
use Google\Service\ShoppingContent\UndeleteConversionSourceRequest;


class Conversionsources extends \Google\Service\Resource
{
  
  public function create($merchantId, ConversionSource $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ConversionSource::class);
  }
  
  public function delete($merchantId, $conversionSourceId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'conversionSourceId' => $conversionSourceId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $conversionSourceId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'conversionSourceId' => $conversionSourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ConversionSource::class);
  }
  
  public function listConversionsources($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConversionSourcesResponse::class);
  }
  
  public function patch($merchantId, $conversionSourceId, ConversionSource $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'conversionSourceId' => $conversionSourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ConversionSource::class);
  }
  
  public function undelete($merchantId, $conversionSourceId, UndeleteConversionSourceRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'conversionSourceId' => $conversionSourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('undelete', [$params]);
  }
}


class_alias(Conversionsources::class, 'Google_Service_ShoppingContent_Resource_Conversionsources');
