<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\PretargetingConfig as PretargetingConfigModel;
use Google\Service\AdExchangeBuyer\PretargetingConfigList;


class PretargetingConfig extends \Google\Service\Resource
{
  
  public function delete($accountId, $configId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'configId' => $configId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($accountId, $configId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'configId' => $configId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PretargetingConfigModel::class);
  }
  
  public function insert($accountId, PretargetingConfigModel $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], PretargetingConfigModel::class);
  }
  
  public function listPretargetingConfig($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PretargetingConfigList::class);
  }
  
  public function patch($accountId, $configId, PretargetingConfigModel $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'configId' => $configId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], PretargetingConfigModel::class);
  }
  
  public function update($accountId, $configId, PretargetingConfigModel $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'configId' => $configId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PretargetingConfigModel::class);
  }
}


class_alias(PretargetingConfig::class, 'Google_Service_AdExchangeBuyer_Resource_PretargetingConfig');
