<?php


namespace Google\Service\ManagedKafka;

class AddAclEntryResponse extends \Google\Model
{
  protected $aclType = Acl::class;
  protected $aclDataType = '';
  
  public $aclCreated;

  
  public function setAcl(Acl $acl)
  {
    $this->acl = $acl;
  }
  
  public function getAcl()
  {
    return $this->acl;
  }
  
  public function setAclCreated($aclCreated)
  {
    $this->aclCreated = $aclCreated;
  }
  
  public function getAclCreated()
  {
    return $this->aclCreated;
  }
}


class_alias(AddAclEntryResponse::class, 'Google_Service_ManagedKafka_AddAclEntryResponse');
