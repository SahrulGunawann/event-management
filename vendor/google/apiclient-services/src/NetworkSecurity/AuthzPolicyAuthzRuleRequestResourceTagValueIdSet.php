<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleRequestResourceTagValueIdSet extends \Google\Collection
{
  protected $collection_key = 'ids';
  
  public $ids;

  
  public function setIds($ids)
  {
    $this->ids = $ids;
  }
  
  public function getIds()
  {
    return $this->ids;
  }
}


class_alias(AuthzPolicyAuthzRuleRequestResourceTagValueIdSet::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleRequestResourceTagValueIdSet');
