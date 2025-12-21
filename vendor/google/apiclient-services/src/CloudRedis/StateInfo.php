<?php


namespace Google\Service\CloudRedis;

class StateInfo extends \Google\Model
{
  protected $updateInfoType = UpdateInfo::class;
  protected $updateInfoDataType = '';

  
  public function setUpdateInfo(UpdateInfo $updateInfo)
  {
    $this->updateInfo = $updateInfo;
  }
  
  public function getUpdateInfo()
  {
    return $this->updateInfo;
  }
}


class_alias(StateInfo::class, 'Google_Service_CloudRedis_StateInfo');
