<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\StoreLayoutPagesListResponse;
use Google\Service\AndroidEnterprise\StorePage;


class Storelayoutpages extends \Google\Service\Resource
{
  
  public function delete($enterpriseId, $pageId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'pageId' => $pageId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($enterpriseId, $pageId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'pageId' => $pageId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], StorePage::class);
  }
  
  public function insert($enterpriseId, StorePage $postBody, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], StorePage::class);
  }
  
  public function listStorelayoutpages($enterpriseId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], StoreLayoutPagesListResponse::class);
  }
  
  public function update($enterpriseId, $pageId, StorePage $postBody, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'pageId' => $pageId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], StorePage::class);
  }
}


class_alias(Storelayoutpages::class, 'Google_Service_AndroidEnterprise_Resource_Storelayoutpages');
