<?php


namespace Google\Service\CloudIdentity;

class GroupRelation extends \Google\Collection
{
  
  public const RELATION_TYPE_RELATION_TYPE_UNSPECIFIED = 'RELATION_TYPE_UNSPECIFIED';
  
  public const RELATION_TYPE_DIRECT = 'DIRECT';
  
  public const RELATION_TYPE_INDIRECT = 'INDIRECT';
  
  public const RELATION_TYPE_DIRECT_AND_INDIRECT = 'DIRECT_AND_INDIRECT';
  protected $collection_key = 'roles';
  
  public $displayName;
  
  public $group;
  protected $groupKeyType = EntityKey::class;
  protected $groupKeyDataType = '';
  
  public $labels;
  
  public $relationType;
  protected $rolesType = TransitiveMembershipRole::class;
  protected $rolesDataType = 'array';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setGroupKey(EntityKey $groupKey)
  {
    $this->groupKey = $groupKey;
  }
  
  public function getGroupKey()
  {
    return $this->groupKey;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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


class_alias(GroupRelation::class, 'Google_Service_CloudIdentity_GroupRelation');
