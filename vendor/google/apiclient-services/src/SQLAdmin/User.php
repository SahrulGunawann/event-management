<?php


namespace Google\Service\SQLAdmin;

class User extends \Google\Collection
{
  
  public const DUAL_PASSWORD_TYPE_DUAL_PASSWORD_TYPE_UNSPECIFIED = 'DUAL_PASSWORD_TYPE_UNSPECIFIED';
  
  public const DUAL_PASSWORD_TYPE_NO_MODIFY_DUAL_PASSWORD = 'NO_MODIFY_DUAL_PASSWORD';
  
  public const DUAL_PASSWORD_TYPE_NO_DUAL_PASSWORD = 'NO_DUAL_PASSWORD';
  
  public const DUAL_PASSWORD_TYPE_DUAL_PASSWORD = 'DUAL_PASSWORD';
  
  public const IAM_STATUS_IAM_STATUS_UNSPECIFIED = 'IAM_STATUS_UNSPECIFIED';
  
  public const IAM_STATUS_INACTIVE = 'INACTIVE';
  
  public const IAM_STATUS_ACTIVE = 'ACTIVE';
  
  public const TYPE_BUILT_IN = 'BUILT_IN';
  
  public const TYPE_CLOUD_IAM_USER = 'CLOUD_IAM_USER';
  
  public const TYPE_CLOUD_IAM_SERVICE_ACCOUNT = 'CLOUD_IAM_SERVICE_ACCOUNT';
  
  public const TYPE_CLOUD_IAM_GROUP = 'CLOUD_IAM_GROUP';
  
  public const TYPE_CLOUD_IAM_GROUP_USER = 'CLOUD_IAM_GROUP_USER';
  
  public const TYPE_CLOUD_IAM_GROUP_SERVICE_ACCOUNT = 'CLOUD_IAM_GROUP_SERVICE_ACCOUNT';
  
  public const TYPE_ENTRAID_USER = 'ENTRAID_USER';
  protected $collection_key = 'databaseRoles';
  
  public $databaseRoles;
  
  public $dualPasswordType;
  
  public $etag;
  
  public $host;
  
  public $iamEmail;
  
  public $iamStatus;
  
  public $instance;
  
  public $kind;
  
  public $name;
  
  public $password;
  protected $passwordPolicyType = UserPasswordValidationPolicy::class;
  protected $passwordPolicyDataType = '';
  
  public $project;
  protected $sqlserverUserDetailsType = SqlServerUserDetails::class;
  protected $sqlserverUserDetailsDataType = '';
  
  public $type;

  
  public function setDatabaseRoles($databaseRoles)
  {
    $this->databaseRoles = $databaseRoles;
  }
  
  public function getDatabaseRoles()
  {
    return $this->databaseRoles;
  }
  
  public function setDualPasswordType($dualPasswordType)
  {
    $this->dualPasswordType = $dualPasswordType;
  }
  
  public function getDualPasswordType()
  {
    return $this->dualPasswordType;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setIamEmail($iamEmail)
  {
    $this->iamEmail = $iamEmail;
  }
  
  public function getIamEmail()
  {
    return $this->iamEmail;
  }
  
  public function setIamStatus($iamStatus)
  {
    $this->iamStatus = $iamStatus;
  }
  
  public function getIamStatus()
  {
    return $this->iamStatus;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setPasswordPolicy(UserPasswordValidationPolicy $passwordPolicy)
  {
    $this->passwordPolicy = $passwordPolicy;
  }
  
  public function getPasswordPolicy()
  {
    return $this->passwordPolicy;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setSqlserverUserDetails(SqlServerUserDetails $sqlserverUserDetails)
  {
    $this->sqlserverUserDetails = $sqlserverUserDetails;
  }
  
  public function getSqlserverUserDetails()
  {
    return $this->sqlserverUserDetails;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(User::class, 'Google_Service_SQLAdmin_User');
