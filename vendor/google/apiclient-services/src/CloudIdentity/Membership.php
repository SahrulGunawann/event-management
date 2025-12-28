<?php


namespace Google\Service\CloudIdentity;

class Membership extends \Google\Collection
{
  
  public const DELIVERY_SETTING_DELIVERY_SETTING_UNSPECIFIED = 'DELIVERY_SETTING_UNSPECIFIED';
  
  public const DELIVERY_SETTING_ALL_MAIL = 'ALL_MAIL';
  
  public const DELIVERY_SETTING_DIGEST = 'DIGEST';
  
  public const DELIVERY_SETTING_DAILY = 'DAILY';
  
  public const DELIVERY_SETTING_NONE = 'NONE';
  
  public const DELIVERY_SETTING_DISABLED = 'DISABLED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_USER = 'USER';
  
  public const TYPE_SERVICE_ACCOUNT = 'SERVICE_ACCOUNT';
  
  public const TYPE_GROUP = 'GROUP';
  
  public const TYPE_SHARED_DRIVE = 'SHARED_DRIVE';
  
  public const TYPE_CBCM_BROWSER = 'CBCM_BROWSER';
  
  public const TYPE_OTHER = 'OTHER';
  protected $collection_key = 'roles';
  
  public $createTime;
  
  public $deliverySetting;
  
  public $name;
  protected $preferredMemberKeyType = EntityKey::class;
  protected $preferredMemberKeyDataType = '';
  protected $rolesType = MembershipRole::class;
  protected $rolesDataType = 'array';
  
  public $type;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeliverySetting($deliverySetting)
  {
    $this->deliverySetting = $deliverySetting;
  }
  
  public function getDeliverySetting()
  {
    return $this->deliverySetting;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreferredMemberKey(EntityKey $preferredMemberKey)
  {
    $this->preferredMemberKey = $preferredMemberKey;
  }
  
  public function getPreferredMemberKey()
  {
    return $this->preferredMemberKey;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Membership::class, 'Google_Service_CloudIdentity_Membership');
