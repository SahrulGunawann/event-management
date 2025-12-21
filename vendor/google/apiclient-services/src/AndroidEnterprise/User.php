<?php


namespace Google\Service\AndroidEnterprise;

class User extends \Google\Model
{
  public const ACCOUNT_TYPE_deviceAccount = 'deviceAccount';
  public const ACCOUNT_TYPE_userAccount = 'userAccount';
  public const MANAGEMENT_TYPE_googleManaged = 'googleManaged';
  public const MANAGEMENT_TYPE_emmManaged = 'emmManaged';
  
  public $accountIdentifier;
  
  public $accountType;
  
  public $displayName;
  
  public $id;
  
  public $managementType;
  
  public $primaryEmail;

  
  public function setAccountIdentifier($accountIdentifier)
  {
    $this->accountIdentifier = $accountIdentifier;
  }
  
  public function getAccountIdentifier()
  {
    return $this->accountIdentifier;
  }
  
  public function setAccountType($accountType)
  {
    $this->accountType = $accountType;
  }
  
  public function getAccountType()
  {
    return $this->accountType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setManagementType($managementType)
  {
    $this->managementType = $managementType;
  }
  
  public function getManagementType()
  {
    return $this->managementType;
  }
  
  public function setPrimaryEmail($primaryEmail)
  {
    $this->primaryEmail = $primaryEmail;
  }
  
  public function getPrimaryEmail()
  {
    return $this->primaryEmail;
  }
}


class_alias(User::class, 'Google_Service_AndroidEnterprise_User');
