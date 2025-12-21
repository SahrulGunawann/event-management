<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\OrgUnit;
use Google\Service\Directory\OrgUnits as OrgUnitsModel;


class Orgunits extends \Google\Service\Resource
{
  
  public function delete($customerId, $orgUnitPath, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'orgUnitPath' => $orgUnitPath];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customerId, $orgUnitPath, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'orgUnitPath' => $orgUnitPath];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OrgUnit::class);
  }
  
  public function insert($customerId, OrgUnit $postBody, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], OrgUnit::class);
  }
  
  public function listOrgunits($customerId, $optParams = [])
  {
    $params = ['customerId' => $customerId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OrgUnitsModel::class);
  }
  
  public function patch($customerId, $orgUnitPath, OrgUnit $postBody, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'orgUnitPath' => $orgUnitPath, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], OrgUnit::class);
  }
  
  public function update($customerId, $orgUnitPath, OrgUnit $postBody, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'orgUnitPath' => $orgUnitPath, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], OrgUnit::class);
  }
}


class_alias(Orgunits::class, 'Google_Service_Directory_Resource_Orgunits');
