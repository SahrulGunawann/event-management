<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyAuthzRuleRequestResource extends \Google\Model
{
  protected $iamServiceAccountType = AuthzPolicyAuthzRuleStringMatch::class;
  protected $iamServiceAccountDataType = '';
  protected $tagValueIdSetType = AuthzPolicyAuthzRuleRequestResourceTagValueIdSet::class;
  protected $tagValueIdSetDataType = '';

  
  public function setIamServiceAccount(AuthzPolicyAuthzRuleStringMatch $iamServiceAccount)
  {
    $this->iamServiceAccount = $iamServiceAccount;
  }
  
  public function getIamServiceAccount()
  {
    return $this->iamServiceAccount;
  }
  
  public function setTagValueIdSet(AuthzPolicyAuthzRuleRequestResourceTagValueIdSet $tagValueIdSet)
  {
    $this->tagValueIdSet = $tagValueIdSet;
  }
  
  public function getTagValueIdSet()
  {
    return $this->tagValueIdSet;
  }
}


class_alias(AuthzPolicyAuthzRuleRequestResource::class, 'Google_Service_NetworkSecurity_AuthzPolicyAuthzRuleRequestResource');
