<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\ExternalTransaction;
use Google\Service\AndroidPublisher\RefundExternalTransactionRequest;


class Externaltransactions extends \Google\Service\Resource
{
  
  public function createexternaltransaction($parent, ExternalTransaction $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createexternaltransaction', [$params], ExternalTransaction::class);
  }
  
  public function getexternaltransaction($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getexternaltransaction', [$params], ExternalTransaction::class);
  }
  
  public function refundexternaltransaction($name, RefundExternalTransactionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('refundexternaltransaction', [$params], ExternalTransaction::class);
  }
}


class_alias(Externaltransactions::class, 'Google_Service_AndroidPublisher_Resource_Externaltransactions');
