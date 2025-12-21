<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteDriveMetadataAclFixRequest extends \Google\Collection
{
  protected $collection_key = 'recipientEmails';
  
  public $recipientEmails;
  
  public $role;
  
  public $shouldFix;

  
  public function setRecipientEmails($recipientEmails)
  {
    $this->recipientEmails = $recipientEmails;
  }
  
  public function getRecipientEmails()
  {
    return $this->recipientEmails;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setShouldFix($shouldFix)
  {
    $this->shouldFix = $shouldFix;
  }
  
  public function getShouldFix()
  {
    return $this->shouldFix;
  }
}


class_alias(AppsDynamiteDriveMetadataAclFixRequest::class, 'Google_Service_CloudSearch_AppsDynamiteDriveMetadataAclFixRequest');
