<?php


namespace Google\Service\Container;

class UpdateInfo extends \Google\Model
{
  protected $blueGreenInfoType = BlueGreenInfo::class;
  protected $blueGreenInfoDataType = '';

  
  public function setBlueGreenInfo(BlueGreenInfo $blueGreenInfo)
  {
    $this->blueGreenInfo = $blueGreenInfo;
  }
  
  public function getBlueGreenInfo()
  {
    return $this->blueGreenInfo;
  }
}


class_alias(UpdateInfo::class, 'Google_Service_Container_UpdateInfo');
