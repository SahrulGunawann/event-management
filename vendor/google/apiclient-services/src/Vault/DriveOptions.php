<?php


namespace Google\Service\Vault;

class DriveOptions extends \Google\Model
{
  
  public const CLIENT_SIDE_ENCRYPTED_OPTION_CLIENT_SIDE_ENCRYPTED_OPTION_UNSPECIFIED = 'CLIENT_SIDE_ENCRYPTED_OPTION_UNSPECIFIED';
  
  public const CLIENT_SIDE_ENCRYPTED_OPTION_CLIENT_SIDE_ENCRYPTED_OPTION_ANY = 'CLIENT_SIDE_ENCRYPTED_OPTION_ANY';
  
  public const CLIENT_SIDE_ENCRYPTED_OPTION_CLIENT_SIDE_ENCRYPTED_OPTION_ENCRYPTED = 'CLIENT_SIDE_ENCRYPTED_OPTION_ENCRYPTED';
  
  public const CLIENT_SIDE_ENCRYPTED_OPTION_CLIENT_SIDE_ENCRYPTED_OPTION_UNENCRYPTED = 'CLIENT_SIDE_ENCRYPTED_OPTION_UNENCRYPTED';
  
  public const SHARED_DRIVES_OPTION_SHARED_DRIVES_OPTION_UNSPECIFIED = 'SHARED_DRIVES_OPTION_UNSPECIFIED';
  
  public const SHARED_DRIVES_OPTION_NOT_INCLUDED = 'NOT_INCLUDED';
  
  public const SHARED_DRIVES_OPTION_INCLUDED_IF_ACCOUNT_IS_NOT_A_MEMBER = 'INCLUDED_IF_ACCOUNT_IS_NOT_A_MEMBER';
  
  public const SHARED_DRIVES_OPTION_INCLUDED = 'INCLUDED';
  
  public $clientSideEncryptedOption;
  
  public $includeSharedDrives;
  
  public $includeTeamDrives;
  
  public $sharedDrivesOption;
  
  public $versionDate;

  
  public function setClientSideEncryptedOption($clientSideEncryptedOption)
  {
    $this->clientSideEncryptedOption = $clientSideEncryptedOption;
  }
  
  public function getClientSideEncryptedOption()
  {
    return $this->clientSideEncryptedOption;
  }
  
  public function setIncludeSharedDrives($includeSharedDrives)
  {
    $this->includeSharedDrives = $includeSharedDrives;
  }
  
  public function getIncludeSharedDrives()
  {
    return $this->includeSharedDrives;
  }
  
  public function setIncludeTeamDrives($includeTeamDrives)
  {
    $this->includeTeamDrives = $includeTeamDrives;
  }
  
  public function getIncludeTeamDrives()
  {
    return $this->includeTeamDrives;
  }
  
  public function setSharedDrivesOption($sharedDrivesOption)
  {
    $this->sharedDrivesOption = $sharedDrivesOption;
  }
  
  public function getSharedDrivesOption()
  {
    return $this->sharedDrivesOption;
  }
  
  public function setVersionDate($versionDate)
  {
    $this->versionDate = $versionDate;
  }
  
  public function getVersionDate()
  {
    return $this->versionDate;
  }
}


class_alias(DriveOptions::class, 'Google_Service_Vault_DriveOptions');
