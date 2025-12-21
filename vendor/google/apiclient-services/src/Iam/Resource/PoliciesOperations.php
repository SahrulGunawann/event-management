<?php


namespace Google\Service\Iam\Resource;

use Google\Service\Iam\GoogleLongrunningOperation;


class PoliciesOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(PoliciesOperations::class, 'Google_Service_Iam_Resource_PoliciesOperations');
