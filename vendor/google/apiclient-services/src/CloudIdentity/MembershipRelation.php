<?php


namespace Google\Service\CloudIdentity;

class MembershipRelation extends \Google\Collection
{
  protected $collection_key = 'roles';
  
  public $description;
  
  public $displayName;
  
  public $group;
  protected $groupKeyType = EntityKey::class;
  protected $groupKeyDataType = '';
  
  public $labels;
  
  public $membership;
  protected $rolesType = MembershipRole::class;
  protected $rolesDataType = 'array';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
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
  
  public function setMembership($membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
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


class_alias(MembershipRelation::class, 'Google_Service_CloudIdentity_MembershipRelation');
