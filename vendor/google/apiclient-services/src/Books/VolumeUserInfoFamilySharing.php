<?php


namespace Google\Service\Books;

class VolumeUserInfoFamilySharing extends \Google\Model
{
  
  public $familyRole;
  
  public $isSharingAllowed;
  
  public $isSharingDisabledByFop;

  
  public function setFamilyRole($familyRole)
  {
    $this->familyRole = $familyRole;
  }
  
  public function getFamilyRole()
  {
    return $this->familyRole;
  }
  
  public function setIsSharingAllowed($isSharingAllowed)
  {
    $this->isSharingAllowed = $isSharingAllowed;
  }
  
  public function getIsSharingAllowed()
  {
    return $this->isSharingAllowed;
  }
  
  public function setIsSharingDisabledByFop($isSharingDisabledByFop)
  {
    $this->isSharingDisabledByFop = $isSharingDisabledByFop;
  }
  
  public function getIsSharingDisabledByFop()
  {
    return $this->isSharingDisabledByFop;
  }
}


class_alias(VolumeUserInfoFamilySharing::class, 'Google_Service_Books_VolumeUserInfoFamilySharing');
