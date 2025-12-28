<?php


namespace Google\Service\AndroidManagement;

class UsageLog extends \Google\Collection
{
  protected $collection_key = 'uploadOnCellularAllowed';
  
  public $enabledLogTypes;
  
  public $uploadOnCellularAllowed;

  
  public function setEnabledLogTypes($enabledLogTypes)
  {
    $this->enabledLogTypes = $enabledLogTypes;
  }
  
  public function getEnabledLogTypes()
  {
    return $this->enabledLogTypes;
  }
  
  public function setUploadOnCellularAllowed($uploadOnCellularAllowed)
  {
    $this->uploadOnCellularAllowed = $uploadOnCellularAllowed;
  }
  
  public function getUploadOnCellularAllowed()
  {
    return $this->uploadOnCellularAllowed;
  }
}


class_alias(UsageLog::class, 'Google_Service_AndroidManagement_UsageLog');
