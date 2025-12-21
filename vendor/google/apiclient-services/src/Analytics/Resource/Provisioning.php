<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\AccountTicket;
use Google\Service\Analytics\AccountTreeRequest;
use Google\Service\Analytics\AccountTreeResponse;


class Provisioning extends \Google\Service\Resource
{
  
  public function createAccountTicket(AccountTicket $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createAccountTicket', [$params], AccountTicket::class);
  }
  
  public function createAccountTree(AccountTreeRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createAccountTree', [$params], AccountTreeResponse::class);
  }
}


class_alias(Provisioning::class, 'Google_Service_Analytics_Resource_Provisioning');
