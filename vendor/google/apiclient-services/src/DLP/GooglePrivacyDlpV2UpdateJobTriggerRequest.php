<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2UpdateJobTriggerRequest extends \Google\Model
{
  protected $jobTriggerType = GooglePrivacyDlpV2JobTrigger::class;
  protected $jobTriggerDataType = '';
  
  public $updateMask;

  
  public function setJobTrigger(GooglePrivacyDlpV2JobTrigger $jobTrigger)
  {
    $this->jobTrigger = $jobTrigger;
  }
  
  public function getJobTrigger()
  {
    return $this->jobTrigger;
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


class_alias(GooglePrivacyDlpV2UpdateJobTriggerRequest::class, 'Google_Service_DLP_GooglePrivacyDlpV2UpdateJobTriggerRequest');
