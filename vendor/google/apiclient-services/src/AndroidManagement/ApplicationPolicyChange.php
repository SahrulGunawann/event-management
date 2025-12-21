<?php


namespace Google\Service\AndroidManagement;

class ApplicationPolicyChange extends \Google\Model
{
  protected $applicationType = ApplicationPolicy::class;
  protected $applicationDataType = '';
  
  public $updateMask;

  
  public function setApplication(ApplicationPolicy $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(ApplicationPolicyChange::class, 'Google_Service_AndroidManagement_ApplicationPolicyChange');
