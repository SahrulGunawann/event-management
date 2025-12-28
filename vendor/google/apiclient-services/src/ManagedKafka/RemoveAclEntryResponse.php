<?php


namespace Google\Service\ManagedKafka;

class RemoveAclEntryResponse extends \Google\Model
{
  protected $aclType = Acl::class;
  protected $aclDataType = '';
  
  public $aclDeleted;

  
  public function setAcl(Acl $acl)
  {
    $this->acl = $acl;
  }
  
  public function getAcl()
  {
    return $this->acl;
  }
  
  public function setAclDeleted($aclDeleted)
  {
    $this->aclDeleted = $aclDeleted;
  }
  
  public function getAclDeleted()
  {
    return $this->aclDeleted;
  }
}


class_alias(RemoveAclEntryResponse::class, 'Google_Service_ManagedKafka_RemoveAclEntryResponse');
