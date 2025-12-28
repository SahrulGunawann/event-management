<?php


namespace Google\Service\Vault;

class MailOptions extends \Google\Model
{
  
  public const CLIENT_SIDE_ENCRYPTED_OPTION_CLIENT_SIDE_ENCRYPTED_OPTION_UNSPECIFIED = 'CLIENT_SIDE_ENCRYPTED_OPTION_UNSPECIFIED';
  
  public const CLIENT_SIDE_ENCRYPTED_OPTION_CLIENT_SIDE_ENCRYPTED_OPTION_ANY = 'CLIENT_SIDE_ENCRYPTED_OPTION_ANY';
  
  public const CLIENT_SIDE_ENCRYPTED_OPTION_CLIENT_SIDE_ENCRYPTED_OPTION_ENCRYPTED = 'CLIENT_SIDE_ENCRYPTED_OPTION_ENCRYPTED';
  
  public const CLIENT_SIDE_ENCRYPTED_OPTION_CLIENT_SIDE_ENCRYPTED_OPTION_UNENCRYPTED = 'CLIENT_SIDE_ENCRYPTED_OPTION_UNENCRYPTED';
  
  public $clientSideEncryptedOption;
  
  public $excludeDrafts;

  
  public function setClientSideEncryptedOption($clientSideEncryptedOption)
  {
    $this->clientSideEncryptedOption = $clientSideEncryptedOption;
  }
  
  public function getClientSideEncryptedOption()
  {
    return $this->clientSideEncryptedOption;
  }
  
  public function setExcludeDrafts($excludeDrafts)
  {
    $this->excludeDrafts = $excludeDrafts;
  }
  
  public function getExcludeDrafts()
  {
    return $this->excludeDrafts;
  }
}


class_alias(MailOptions::class, 'Google_Service_Vault_MailOptions');
