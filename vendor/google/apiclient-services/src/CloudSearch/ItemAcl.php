<?php


namespace Google\Service\CloudSearch;

class ItemAcl extends \Google\Collection
{
  
  public const ACL_INHERITANCE_TYPE_NOT_APPLICABLE = 'NOT_APPLICABLE';
  
  public const ACL_INHERITANCE_TYPE_CHILD_OVERRIDE = 'CHILD_OVERRIDE';
  
  public const ACL_INHERITANCE_TYPE_PARENT_OVERRIDE = 'PARENT_OVERRIDE';
  
  public const ACL_INHERITANCE_TYPE_BOTH_PERMIT = 'BOTH_PERMIT';
  protected $collection_key = 'readers';
  
  public $aclInheritanceType;
  protected $deniedReadersType = Principal::class;
  protected $deniedReadersDataType = 'array';
  
  public $inheritAclFrom;
  protected $ownersType = Principal::class;
  protected $ownersDataType = 'array';
  protected $readersType = Principal::class;
  protected $readersDataType = 'array';

  
  public function setAclInheritanceType($aclInheritanceType)
  {
    $this->aclInheritanceType = $aclInheritanceType;
  }
  
  public function getAclInheritanceType()
  {
    return $this->aclInheritanceType;
  }
  
  public function setDeniedReaders($deniedReaders)
  {
    $this->deniedReaders = $deniedReaders;
  }
  
  public function getDeniedReaders()
  {
    return $this->deniedReaders;
  }
  
  public function setInheritAclFrom($inheritAclFrom)
  {
    $this->inheritAclFrom = $inheritAclFrom;
  }
  
  public function getInheritAclFrom()
  {
    return $this->inheritAclFrom;
  }
  
  public function setOwners($owners)
  {
    $this->owners = $owners;
  }
  
  public function getOwners()
  {
    return $this->owners;
  }
  
  public function setReaders($readers)
  {
    $this->readers = $readers;
  }
  
  public function getReaders()
  {
    return $this->readers;
  }
}


class_alias(ItemAcl::class, 'Google_Service_CloudSearch_ItemAcl');
