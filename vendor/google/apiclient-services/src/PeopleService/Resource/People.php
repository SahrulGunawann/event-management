<?php


namespace Google\Service\PeopleService\Resource;

use Google\Service\PeopleService\BatchCreateContactsRequest;
use Google\Service\PeopleService\BatchCreateContactsResponse;
use Google\Service\PeopleService\BatchDeleteContactsRequest;
use Google\Service\PeopleService\BatchUpdateContactsRequest;
use Google\Service\PeopleService\BatchUpdateContactsResponse;
use Google\Service\PeopleService\DeleteContactPhotoResponse;
use Google\Service\PeopleService\GetPeopleResponse;
use Google\Service\PeopleService\ListDirectoryPeopleResponse;
use Google\Service\PeopleService\PeopleEmpty;
use Google\Service\PeopleService\Person;
use Google\Service\PeopleService\SearchDirectoryPeopleResponse;
use Google\Service\PeopleService\SearchResponse;
use Google\Service\PeopleService\UpdateContactPhotoRequest;
use Google\Service\PeopleService\UpdateContactPhotoResponse;


class People extends \Google\Service\Resource
{
  
  public function batchCreateContacts(BatchCreateContactsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchCreateContacts', [$params], BatchCreateContactsResponse::class);
  }
  
  public function batchDeleteContacts(BatchDeleteContactsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchDeleteContacts', [$params], PeopleEmpty::class);
  }
  
  public function batchUpdateContacts(BatchUpdateContactsRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdateContacts', [$params], BatchUpdateContactsResponse::class);
  }
  
  public function createContact(Person $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createContact', [$params], Person::class);
  }
  
  public function deleteContact($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('deleteContact', [$params], PeopleEmpty::class);
  }
  
  public function deleteContactPhoto($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('deleteContactPhoto', [$params], DeleteContactPhotoResponse::class);
  }
  
  public function get($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Person::class);
  }
  
  public function getBatchGet($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getBatchGet', [$params], GetPeopleResponse::class);
  }
  
  public function listDirectoryPeople($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('listDirectoryPeople', [$params], ListDirectoryPeopleResponse::class);
  }
  
  public function searchContacts($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('searchContacts', [$params], SearchResponse::class);
  }
  
  public function searchDirectoryPeople($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('searchDirectoryPeople', [$params], SearchDirectoryPeopleResponse::class);
  }
  
  public function updateContact($resourceName, Person $postBody, $optParams = [])
  {
    $params = ['resourceName' => $resourceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateContact', [$params], Person::class);
  }
  
  public function updateContactPhoto($resourceName, UpdateContactPhotoRequest $postBody, $optParams = [])
  {
    $params = ['resourceName' => $resourceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateContactPhoto', [$params], UpdateContactPhotoResponse::class);
  }
}


class_alias(People::class, 'Google_Service_PeopleService_Resource_People');
