<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\EditCustomerMatchMembersRequest;
use Google\Service\DisplayVideo\EditCustomerMatchMembersResponse;
use Google\Service\DisplayVideo\FirstAndThirdPartyAudience;
use Google\Service\DisplayVideo\ListFirstAndThirdPartyAudiencesResponse;


class FirstAndThirdPartyAudiences extends \Google\Service\Resource
{
  
  public function create(FirstAndThirdPartyAudience $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], FirstAndThirdPartyAudience::class);
  }
  
  public function editCustomerMatchMembers($firstAndThirdPartyAudienceId, EditCustomerMatchMembersRequest $postBody, $optParams = [])
  {
    $params = ['firstAndThirdPartyAudienceId' => $firstAndThirdPartyAudienceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('editCustomerMatchMembers', [$params], EditCustomerMatchMembersResponse::class);
  }
  
  public function get($firstAndThirdPartyAudienceId, $optParams = [])
  {
    $params = ['firstAndThirdPartyAudienceId' => $firstAndThirdPartyAudienceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FirstAndThirdPartyAudience::class);
  }
  
  public function listFirstAndThirdPartyAudiences($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFirstAndThirdPartyAudiencesResponse::class);
  }
  
  public function patch($firstAndThirdPartyAudienceId, FirstAndThirdPartyAudience $postBody, $optParams = [])
  {
    $params = ['firstAndThirdPartyAudienceId' => $firstAndThirdPartyAudienceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FirstAndThirdPartyAudience::class);
  }
}


class_alias(FirstAndThirdPartyAudiences::class, 'Google_Service_DisplayVideo_Resource_FirstAndThirdPartyAudiences');
