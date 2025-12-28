<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\Budget as BudgetModel;


class Budget extends \Google\Service\Resource
{
  
  public function get($accountId, $billingId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'billingId' => $billingId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], BudgetModel::class);
  }
  
  public function patch($accountId, $billingId, BudgetModel $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'billingId' => $billingId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], BudgetModel::class);
  }
  
  public function update($accountId, $billingId, BudgetModel $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'billingId' => $billingId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], BudgetModel::class);
  }
}


class_alias(Budget::class, 'Google_Service_AdExchangeBuyer_Resource_Budget');
