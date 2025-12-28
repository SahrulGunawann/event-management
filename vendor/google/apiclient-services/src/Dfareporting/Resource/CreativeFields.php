<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\CreativeField;
use Google\Service\Dfareporting\CreativeFieldsListResponse;


class CreativeFields extends \Google\Service\Resource
{
  
  public function delete($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CreativeField::class);
  }
  
  public function insert($profileId, CreativeField $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CreativeField::class);
  }
  
  public function listCreativeFields($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CreativeFieldsListResponse::class);
  }
  
  public function patch($profileId, $id, CreativeField $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CreativeField::class);
  }
  
  public function update($profileId, CreativeField $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], CreativeField::class);
  }
}


class_alias(CreativeFields::class, 'Google_Service_Dfareporting_Resource_CreativeFields');
