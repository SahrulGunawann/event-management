<?php


namespace Google\Service\CloudHealthcare;

class ApplyAdminConsentsRequest extends \Google\Model
{
  protected $newConsentsListType = AdminConsents::class;
  protected $newConsentsListDataType = '';
  
  public $validateOnly;

  
  public function setNewConsentsList(AdminConsents $newConsentsList)
  {
    $this->newConsentsList = $newConsentsList;
  }
  
  public function getNewConsentsList()
  {
    return $this->newConsentsList;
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


class_alias(ApplyAdminConsentsRequest::class, 'Google_Service_CloudHealthcare_ApplyAdminConsentsRequest');
