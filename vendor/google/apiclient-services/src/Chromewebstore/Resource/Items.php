<?php


namespace Google\Service\Chromewebstore\Resource;

use Google\Service\Chromewebstore\Item;
use Google\Service\Chromewebstore\Item2;
use Google\Service\Chromewebstore\PublishRequest;


class Items extends \Google\Service\Resource
{
  
  public function get($itemId, $optParams = [])
  {
    $params = ['itemId' => $itemId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Item::class);
  }
  
  public function insert($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Item::class);
  }
  
  public function publish($itemId, PublishRequest $postBody, $optParams = [])
  {
    $params = ['itemId' => $itemId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('publish', [$params], Item2::class);
  }
  
  public function update($itemId, Item $postBody, $optParams = [])
  {
    $params = ['itemId' => $itemId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Item::class);
  }
}


class_alias(Items::class, 'Google_Service_Chromewebstore_Resource_Items');
