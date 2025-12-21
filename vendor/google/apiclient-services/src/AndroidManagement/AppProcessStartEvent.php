<?php


namespace Google\Service\AndroidManagement;

class AppProcessStartEvent extends \Google\Model
{
  protected $processInfoType = AppProcessInfo::class;
  protected $processInfoDataType = '';

  
  public function setProcessInfo(AppProcessInfo $processInfo)
  {
    $this->processInfo = $processInfo;
  }
  
  public function getProcessInfo()
  {
    return $this->processInfo;
  }
}


class_alias(AppProcessStartEvent::class, 'Google_Service_AndroidManagement_AppProcessStartEvent');
