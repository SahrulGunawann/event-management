<?php


namespace Google\Service\Books;

class FamilyInfo extends \Google\Model
{
  
  public $kind;
  protected $membershipType = FamilyInfoMembership::class;
  protected $membershipDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMembership(FamilyInfoMembership $membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
}


class_alias(FamilyInfo::class, 'Google_Service_Books_FamilyInfo');
