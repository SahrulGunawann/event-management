<?php


namespace Google\Service\AndroidManagement;

class CrossProfilePolicies extends \Google\Model
{
  
  public const CROSS_PROFILE_APP_FUNCTIONS_CROSS_PROFILE_APP_FUNCTIONS_UNSPECIFIED = 'CROSS_PROFILE_APP_FUNCTIONS_UNSPECIFIED';
  
  public const CROSS_PROFILE_APP_FUNCTIONS_CROSS_PROFILE_APP_FUNCTIONS_DISALLOWED = 'CROSS_PROFILE_APP_FUNCTIONS_DISALLOWED';
  
  public const CROSS_PROFILE_APP_FUNCTIONS_CROSS_PROFILE_APP_FUNCTIONS_ALLOWED = 'CROSS_PROFILE_APP_FUNCTIONS_ALLOWED';
  
  public const CROSS_PROFILE_COPY_PASTE_CROSS_PROFILE_COPY_PASTE_UNSPECIFIED = 'CROSS_PROFILE_COPY_PASTE_UNSPECIFIED';
  
  public const CROSS_PROFILE_COPY_PASTE_COPY_FROM_WORK_TO_PERSONAL_DISALLOWED = 'COPY_FROM_WORK_TO_PERSONAL_DISALLOWED';
  
  public const CROSS_PROFILE_COPY_PASTE_CROSS_PROFILE_COPY_PASTE_ALLOWED = 'CROSS_PROFILE_COPY_PASTE_ALLOWED';
  
  public const CROSS_PROFILE_DATA_SHARING_CROSS_PROFILE_DATA_SHARING_UNSPECIFIED = 'CROSS_PROFILE_DATA_SHARING_UNSPECIFIED';
  
  public const CROSS_PROFILE_DATA_SHARING_CROSS_PROFILE_DATA_SHARING_DISALLOWED = 'CROSS_PROFILE_DATA_SHARING_DISALLOWED';
  
  public const CROSS_PROFILE_DATA_SHARING_DATA_SHARING_FROM_WORK_TO_PERSONAL_DISALLOWED = 'DATA_SHARING_FROM_WORK_TO_PERSONAL_DISALLOWED';
  
  public const CROSS_PROFILE_DATA_SHARING_CROSS_PROFILE_DATA_SHARING_ALLOWED = 'CROSS_PROFILE_DATA_SHARING_ALLOWED';
  
  public const SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_UNSPECIFIED = 'SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_UNSPECIFIED';
  
  public const SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_DISALLOWED = 'SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_DISALLOWED';
  
  public const SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_ALLOWED = 'SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_ALLOWED';
  
  public const SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_DISALLOWED_EXCEPT_SYSTEM = 'SHOW_WORK_CONTACTS_IN_PERSONAL_PROFILE_DISALLOWED_EXCEPT_SYSTEM';
  
  public const WORK_PROFILE_WIDGETS_DEFAULT_WORK_PROFILE_WIDGETS_DEFAULT_UNSPECIFIED = 'WORK_PROFILE_WIDGETS_DEFAULT_UNSPECIFIED';
  
  public const WORK_PROFILE_WIDGETS_DEFAULT_WORK_PROFILE_WIDGETS_DEFAULT_ALLOWED = 'WORK_PROFILE_WIDGETS_DEFAULT_ALLOWED';
  
  public const WORK_PROFILE_WIDGETS_DEFAULT_WORK_PROFILE_WIDGETS_DEFAULT_DISALLOWED = 'WORK_PROFILE_WIDGETS_DEFAULT_DISALLOWED';
  
  public $crossProfileAppFunctions;
  
  public $crossProfileCopyPaste;
  
  public $crossProfileDataSharing;
  protected $exemptionsToShowWorkContactsInPersonalProfileType = PackageNameList::class;
  protected $exemptionsToShowWorkContactsInPersonalProfileDataType = '';
  
  public $showWorkContactsInPersonalProfile;
  
  public $workProfileWidgetsDefault;

  
  public function setCrossProfileAppFunctions($crossProfileAppFunctions)
  {
    $this->crossProfileAppFunctions = $crossProfileAppFunctions;
  }
  
  public function getCrossProfileAppFunctions()
  {
    return $this->crossProfileAppFunctions;
  }
  
  public function setCrossProfileCopyPaste($crossProfileCopyPaste)
  {
    $this->crossProfileCopyPaste = $crossProfileCopyPaste;
  }
  
  public function getCrossProfileCopyPaste()
  {
    return $this->crossProfileCopyPaste;
  }
  
  public function setCrossProfileDataSharing($crossProfileDataSharing)
  {
    $this->crossProfileDataSharing = $crossProfileDataSharing;
  }
  
  public function getCrossProfileDataSharing()
  {
    return $this->crossProfileDataSharing;
  }
  
  public function setExemptionsToShowWorkContactsInPersonalProfile(PackageNameList $exemptionsToShowWorkContactsInPersonalProfile)
  {
    $this->exemptionsToShowWorkContactsInPersonalProfile = $exemptionsToShowWorkContactsInPersonalProfile;
  }
  
  public function getExemptionsToShowWorkContactsInPersonalProfile()
  {
    return $this->exemptionsToShowWorkContactsInPersonalProfile;
  }
  
  public function setShowWorkContactsInPersonalProfile($showWorkContactsInPersonalProfile)
  {
    $this->showWorkContactsInPersonalProfile = $showWorkContactsInPersonalProfile;
  }
  
  public function getShowWorkContactsInPersonalProfile()
  {
    return $this->showWorkContactsInPersonalProfile;
  }
  
  public function setWorkProfileWidgetsDefault($workProfileWidgetsDefault)
  {
    $this->workProfileWidgetsDefault = $workProfileWidgetsDefault;
  }
  
  public function getWorkProfileWidgetsDefault()
  {
    return $this->workProfileWidgetsDefault;
  }
}


class_alias(CrossProfilePolicies::class, 'Google_Service_AndroidManagement_CrossProfilePolicies');
