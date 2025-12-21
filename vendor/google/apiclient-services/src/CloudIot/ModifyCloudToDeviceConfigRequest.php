<?php


namespace Google\Service\CloudIot;

class ModifyCloudToDeviceConfigRequest extends \Google\Model
{
  
  public $binaryData;
  
  public $versionToUpdate;

  
  public function setBinaryData($binaryData)
  {
    $this->binaryData = $binaryData;
  }
  
  public function getBinaryData()
  {
    return $this->binaryData;
  }
  
  public function setVersionToUpdate($versionToUpdate)
  {
    $this->versionToUpdate = $versionToUpdate;
  }
  
  public function getVersionToUpdate()
  {
    return $this->versionToUpdate;
  }
}


class_alias(ModifyCloudToDeviceConfigRequest::class, 'Google_Service_CloudIot_ModifyCloudToDeviceConfigRequest');
