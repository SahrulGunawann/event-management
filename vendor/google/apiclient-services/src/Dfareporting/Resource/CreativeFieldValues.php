<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\CreativeFieldValue;
use Google\Service\Dfareporting\CreativeFieldValuesListResponse;


class CreativeFieldValues extends \Google\Service\Resource
{
  
  public function delete($profileId, $creativeFieldId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'creativeFieldId' => $creativeFieldId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($profileId, $creativeFieldId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'creativeFieldId' => $creativeFieldId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CreativeFieldValue::class);
  }
  
  public function insert($profileId, $creativeFieldId, CreativeFieldValue $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'creativeFieldId' => $creativeFieldId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CreativeFieldValue::class);
  }
  
  public function listCreativeFieldValues($profileId, $creativeFieldId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'creativeFieldId' => $creativeFieldId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CreativeFieldValuesListResponse::class);
  }
  
  public function patch($profileId, $creativeFieldId, $id, CreativeFieldValue $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'creativeFieldId' => $creativeFieldId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CreativeFieldValue::class);
  }
  
  public function update($profileId, $creativeFieldId, CreativeFieldValue $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'creativeFieldId' => $creativeFieldId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], CreativeFieldValue::class);
  }
}


class_alias(CreativeFieldValues::class, 'Google_Service_Dfareporting_Resource_CreativeFieldValues');
