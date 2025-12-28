<?php


namespace Google\Service\Vault;

class AddMatterPermissionsRequest extends \Google\Model
{
  
  public $ccMe;
  protected $matterPermissionType = MatterPermission::class;
  protected $matterPermissionDataType = '';
  
  public $sendEmails;

  
  public function setCcMe($ccMe)
  {
    $this->ccMe = $ccMe;
  }
  
  public function getCcMe()
  {
    return $this->ccMe;
  }
  
  public function setMatterPermission(MatterPermission $matterPermission)
  {
    $this->matterPermission = $matterPermission;
  }
  
  public function getMatterPermission()
  {
    return $this->matterPermission;
  }
  
  public function setSendEmails($sendEmails)
  {
    $this->sendEmails = $sendEmails;
  }
  
  public function getSendEmails()
  {
    return $this->sendEmails;
  }
}


class_alias(AddMatterPermissionsRequest::class, 'Google_Service_Vault_AddMatterPermissionsRequest');
