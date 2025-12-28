<?php


namespace Google\Service\Dfareporting;

class AccountUserProfile extends \Google\Model
{
  
  public const TRAFFICKER_TYPE_INTERNAL_NON_TRAFFICKER = 'INTERNAL_NON_TRAFFICKER';
  
  public const TRAFFICKER_TYPE_INTERNAL_TRAFFICKER = 'INTERNAL_TRAFFICKER';
  
  public const TRAFFICKER_TYPE_EXTERNAL_TRAFFICKER = 'EXTERNAL_TRAFFICKER';
  
  public const USER_ACCESS_TYPE_NORMAL_USER = 'NORMAL_USER';
  
  public const USER_ACCESS_TYPE_SUPER_USER = 'SUPER_USER';
  
  public const USER_ACCESS_TYPE_INTERNAL_ADMINISTRATOR = 'INTERNAL_ADMINISTRATOR';
  
  public const USER_ACCESS_TYPE_READ_ONLY_SUPER_USER = 'READ_ONLY_SUPER_USER';
  
  public $accountId;
  
  public $active;
  protected $advertiserFilterType = ObjectFilter::class;
  protected $advertiserFilterDataType = '';
  protected $campaignFilterType = ObjectFilter::class;
  protected $campaignFilterDataType = '';
  
  public $comments;
  
  public $email;
  
  public $id;
  
  public $kind;
  
  public $locale;
  
  public $name;
  protected $siteFilterType = ObjectFilter::class;
  protected $siteFilterDataType = '';
  
  public $subaccountId;
  
  public $traffickerType;
  
  public $userAccessType;
  protected $userRoleFilterType = ObjectFilter::class;
  protected $userRoleFilterDataType = '';
  
  public $userRoleId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setAdvertiserFilter(ObjectFilter $advertiserFilter)
  {
    $this->advertiserFilter = $advertiserFilter;
  }
  
  public function getAdvertiserFilter()
  {
    return $this->advertiserFilter;
  }
  
  public function setCampaignFilter(ObjectFilter $campaignFilter)
  {
    $this->campaignFilter = $campaignFilter;
  }
  
  public function getCampaignFilter()
  {
    return $this->campaignFilter;
  }
  
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  
  public function getComments()
  {
    return $this->comments;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocale($locale)
  {
    $this->locale = $locale;
  }
  
  public function getLocale()
  {
    return $this->locale;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSiteFilter(ObjectFilter $siteFilter)
  {
    $this->siteFilter = $siteFilter;
  }
  
  public function getSiteFilter()
  {
    return $this->siteFilter;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
  
  public function setTraffickerType($traffickerType)
  {
    $this->traffickerType = $traffickerType;
  }
  
  public function getTraffickerType()
  {
    return $this->traffickerType;
  }
  
  public function setUserAccessType($userAccessType)
  {
    $this->userAccessType = $userAccessType;
  }
  
  public function getUserAccessType()
  {
    return $this->userAccessType;
  }
  
  public function setUserRoleFilter(ObjectFilter $userRoleFilter)
  {
    $this->userRoleFilter = $userRoleFilter;
  }
  
  public function getUserRoleFilter()
  {
    return $this->userRoleFilter;
  }
  
  public function setUserRoleId($userRoleId)
  {
    $this->userRoleId = $userRoleId;
  }
  
  public function getUserRoleId()
  {
    return $this->userRoleId;
  }
}


class_alias(AccountUserProfile::class, 'Google_Service_Dfareporting_AccountUserProfile');
