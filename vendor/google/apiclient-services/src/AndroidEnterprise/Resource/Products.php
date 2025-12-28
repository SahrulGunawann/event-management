<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\AppRestrictionsSchema;
use Google\Service\AndroidEnterprise\Product;
use Google\Service\AndroidEnterprise\ProductPermissions;
use Google\Service\AndroidEnterprise\ProductsApproveRequest;
use Google\Service\AndroidEnterprise\ProductsGenerateApprovalUrlResponse;
use Google\Service\AndroidEnterprise\ProductsListResponse;


class Products extends \Google\Service\Resource
{
  
  public function approve($enterpriseId, $productId, ProductsApproveRequest $postBody, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'productId' => $productId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('approve', [$params]);
  }
  
  public function generateApprovalUrl($enterpriseId, $productId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('generateApprovalUrl', [$params], ProductsGenerateApprovalUrlResponse::class);
  }
  
  public function get($enterpriseId, $productId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Product::class);
  }
  
  public function getAppRestrictionsSchema($enterpriseId, $productId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('getAppRestrictionsSchema', [$params], AppRestrictionsSchema::class);
  }
  
  public function getPermissions($enterpriseId, $productId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('getPermissions', [$params], ProductPermissions::class);
  }
  
  public function listProducts($enterpriseId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ProductsListResponse::class);
  }
  
  public function unapprove($enterpriseId, $productId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('unapprove', [$params]);
  }
}


class_alias(Products::class, 'Google_Service_AndroidEnterprise_Resource_Products');
