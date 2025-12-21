<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserResponse extends \Google\Model
{
  protected $thirdPartyProfileUserType = GoogleChromeManagementVersionsV1ThirdPartyProfileUser::class;
  protected $thirdPartyProfileUserDataType = '';

  
  public function setThirdPartyProfileUser(GoogleChromeManagementVersionsV1ThirdPartyProfileUser $thirdPartyProfileUser)
  {
    $this->thirdPartyProfileUser = $thirdPartyProfileUser;
  }
  
  public function getThirdPartyProfileUser()
  {
    return $this->thirdPartyProfileUser;
  }
}


class_alias(GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1MoveThirdPartyProfileUserResponse');
