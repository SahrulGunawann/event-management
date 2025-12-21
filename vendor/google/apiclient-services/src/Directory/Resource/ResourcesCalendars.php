<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\CalendarResource;
use Google\Service\Directory\CalendarResources;


class ResourcesCalendars extends \Google\Service\Resource
{
  
  public function delete($customer, $calendarResourceId, $optParams = [])
  {
    $params = ['customer' => $customer, 'calendarResourceId' => $calendarResourceId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customer, $calendarResourceId, $optParams = [])
  {
    $params = ['customer' => $customer, 'calendarResourceId' => $calendarResourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CalendarResource::class);
  }
  
  public function insert($customer, CalendarResource $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], CalendarResource::class);
  }
  
  public function listResourcesCalendars($customer, $optParams = [])
  {
    $params = ['customer' => $customer];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CalendarResources::class);
  }
  
  public function patch($customer, $calendarResourceId, CalendarResource $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'calendarResourceId' => $calendarResourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CalendarResource::class);
  }
  
  public function update($customer, $calendarResourceId, CalendarResource $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'calendarResourceId' => $calendarResourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], CalendarResource::class);
  }
}


class_alias(ResourcesCalendars::class, 'Google_Service_Directory_Resource_ResourcesCalendars');
