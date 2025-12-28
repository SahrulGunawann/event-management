<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteFrontendUser extends \Google\Collection
{
  protected $collection_key = 'phoneNumber';
  
  public $avatarUrl;
  protected $blockRelationshipType = AppsDynamiteSharedUserBlockRelationship::class;
  protected $blockRelationshipDataType = '';
  protected $botInfoType = AppsDynamiteFrontendBotInfo::class;
  protected $botInfoDataType = '';
  
  public $deleted;
  
  public $email;
  
  public $firstName;
  
  public $gender;
  protected $idType = AppsDynamiteUserId::class;
  protected $idDataType = '';
  
  public $isAnonymous;
  
  public $lastName;
  
  public $name;
  protected $organizationInfoType = AppsDynamiteSharedOrganizationInfo::class;
  protected $organizationInfoDataType = '';
  protected $phoneNumberType = AppsDynamiteSharedPhoneNumber::class;
  protected $phoneNumberDataType = 'array';
  
  public $userAccountState;
  
  public $userProfileVisibility;

  
  public function setAvatarUrl($avatarUrl)
  {
    $this->avatarUrl = $avatarUrl;
  }
  
  public function getAvatarUrl()
  {
    return $this->avatarUrl;
  }
  
  public function setBlockRelationship(AppsDynamiteSharedUserBlockRelationship $blockRelationship)
  {
    $this->blockRelationship = $blockRelationship;
  }
  
  public function getBlockRelationship()
  {
    return $this->blockRelationship;
  }
  
  public function setBotInfo(AppsDynamiteFrontendBotInfo $botInfo)
  {
    $this->botInfo = $botInfo;
  }
  
  public function getBotInfo()
  {
    return $this->botInfo;
  }
  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setFirstName($firstName)
  {
    $this->firstName = $firstName;
  }
  
  public function getFirstName()
  {
    return $this->firstName;
  }
  
  public function setGender($gender)
  {
    $this->gender = $gender;
  }
  
  public function getGender()
  {
    return $this->gender;
  }
  
  public function setId(AppsDynamiteUserId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsAnonymous($isAnonymous)
  {
    $this->isAnonymous = $isAnonymous;
  }
  
  public function getIsAnonymous()
  {
    return $this->isAnonymous;
  }
  
  public function setLastName($lastName)
  {
    $this->lastName = $lastName;
  }
  
  public function getLastName()
  {
    return $this->lastName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrganizationInfo(AppsDynamiteSharedOrganizationInfo $organizationInfo)
  {
    $this->organizationInfo = $organizationInfo;
  }
  
  public function getOrganizationInfo()
  {
    return $this->organizationInfo;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setUserAccountState($userAccountState)
  {
    $this->userAccountState = $userAccountState;
  }
  
  public function getUserAccountState()
  {
    return $this->userAccountState;
  }
  
  public function setUserProfileVisibility($userProfileVisibility)
  {
    $this->userProfileVisibility = $userProfileVisibility;
  }
  
  public function getUserProfileVisibility()
  {
    return $this->userProfileVisibility;
  }
}


class_alias(AppsDynamiteFrontendUser::class, 'Google_Service_CloudSearch_AppsDynamiteFrontendUser');
