<?php


namespace Google\Service\CloudDomains;

class ConfigureContactSettingsRequest extends \Google\Collection
{
  protected $collection_key = 'contactNotices';
  
  public $contactNotices;
  protected $contactSettingsType = ContactSettings::class;
  protected $contactSettingsDataType = '';
  
  public $updateMask;
  
  public $validateOnly;

  
  public function setContactNotices($contactNotices)
  {
    $this->contactNotices = $contactNotices;
  }
  
  public function getContactNotices()
  {
    return $this->contactNotices;
  }
  
  public function setContactSettings(ContactSettings $contactSettings)
  {
    $this->contactSettings = $contactSettings;
  }
  
  public function getContactSettings()
  {
    return $this->contactSettings;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(ConfigureContactSettingsRequest::class, 'Google_Service_CloudDomains_ConfigureContactSettingsRequest');
