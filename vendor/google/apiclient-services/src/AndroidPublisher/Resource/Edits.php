<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\AppEdit;


class Edits extends \Google\Service\Resource
{
  
  public function commit($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('commit', [$params], AppEdit::class);
  }
  
  public function delete($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AppEdit::class);
  }
  
  public function insert($packageName, AppEdit $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], AppEdit::class);
  }
  
  public function validate($packageName, $editId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId];
    $params = array_merge($params, $optParams);
    return $this->call('validate', [$params], AppEdit::class);
  }
}


class_alias(Edits::class, 'Google_Service_AndroidPublisher_Resource_Edits');
