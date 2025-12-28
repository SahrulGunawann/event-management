<?php


namespace Google\Service\CloudIdentity;

class MemberRelation extends \Google\Collection
{
  
  public const RELATION_TYPE_RELATION_TYPE_UNSPECIFIED = 'RELATION_TYPE_UNSPECIFIED';
  
  public const RELATION_TYPE_DIRECT = 'DIRECT';
  
  public const RELATION_TYPE_INDIRECT = 'INDIRECT';
  
  public const RELATION_TYPE_DIRECT_AND_INDIRECT = 'DIRECT_AND_INDIRECT';
  protected $collection_key = 'roles';
  
  public $member;
  protected $preferredMemberKeyType = EntityKey::class;
  protected $preferredMemberKeyDataType = 'array';
  
  public $relationType;
  protected $rolesType = TransitiveMembershipRole::class;
  protected $rolesDataType = 'array';

  
  public function setMember($member)
  {
    $this->member = $member;
  }
  
  public function getMember()
  {
    return $this->member;
  }
  
  public function setPreferredMemberKey($preferredMemberKey)
  {
    $this->preferredMemberKey = $preferredMemberKey;
  }
  
  public function getPreferredMemberKey()
  {
    return $this->preferredMemberKey;
  }
  
  public function setRelationType($relationType)
  {
    $this->relationType = $relationType;
  }
  
  public function getRelationType()
  {
    return $this->relationType;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
  }
}


class_alias(MemberRelation::class, 'Google_Service_CloudIdentity_MemberRelation');
