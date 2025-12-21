<?php


namespace Google\Service\Calendar\Resource;

use Google\Service\Calendar\Acl as AclModel;
use Google\Service\Calendar\AclRule;
use Google\Service\Calendar\Channel;


class Acl extends \Google\Service\Resource
{
  
  public function delete($calendarId, $ruleId, $optParams = [])
  {
    $params = ['calendarId' => $calendarId, 'ruleId' => $ruleId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($calendarId, $ruleId, $optParams = [])
  {
    $params = ['calendarId' => $calendarId, 'ruleId' => $ruleId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AclRule::class);
  }
  
  public function insert($calendarId, AclRule $postBody, $optParams = [])
  {
    $params = ['calendarId' => $calendarId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], AclRule::class);
  }
  
  public function listAcl($calendarId, $optParams = [])
  {
    $params = ['calendarId' => $calendarId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AclModel::class);
  }
  
  public function patch($calendarId, $ruleId, AclRule $postBody, $optParams = [])
  {
    $params = ['calendarId' => $calendarId, 'ruleId' => $ruleId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AclRule::class);
  }
  
  public function update($calendarId, $ruleId, AclRule $postBody, $optParams = [])
  {
    $params = ['calendarId' => $calendarId, 'ruleId' => $ruleId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], AclRule::class);
  }
  
  public function watch($calendarId, Channel $postBody, $optParams = [])
  {
    $params = ['calendarId' => $calendarId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('watch', [$params], Channel::class);
  }
}


class_alias(Acl::class, 'Google_Service_Calendar_Resource_Acl');
