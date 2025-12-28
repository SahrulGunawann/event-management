<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\EditCustomerMatchMembersRequest;
use Google\Service\DisplayVideo\EditCustomerMatchMembersResponse;
use Google\Service\DisplayVideo\FirstPartyAndPartnerAudience;
use Google\Service\DisplayVideo\ListFirstPartyAndPartnerAudiencesResponse;


class FirstPartyAndPartnerAudiences extends \Google\Service\Resource
{
  
  public function create(FirstPartyAndPartnerAudience $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], FirstPartyAndPartnerAudience::class);
  }
  
  public function editCustomerMatchMembers($firstPartyAndPartnerAudienceId, EditCustomerMatchMembersRequest $postBody, $optParams = [])
  {
    $params = ['firstPartyAndPartnerAudienceId' => $firstPartyAndPartnerAudienceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('editCustomerMatchMembers', [$params], EditCustomerMatchMembersResponse::class);
  }
  
  public function get($firstPartyAndPartnerAudienceId, $optParams = [])
  {
    $params = ['firstPartyAndPartnerAudienceId' => $firstPartyAndPartnerAudienceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FirstPartyAndPartnerAudience::class);
  }
  
  public function listFirstPartyAndPartnerAudiences($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFirstPartyAndPartnerAudiencesResponse::class);
  }
  
  public function patch($firstPartyAndPartnerAudienceId, FirstPartyAndPartnerAudience $postBody, $optParams = [])
  {
    $params = ['firstPartyAndPartnerAudienceId' => $firstPartyAndPartnerAudienceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FirstPartyAndPartnerAudience::class);
  }
}


class_alias(FirstPartyAndPartnerAudiences::class, 'Google_Service_DisplayVideo_Resource_FirstPartyAndPartnerAudiences');
