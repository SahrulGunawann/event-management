<?php


namespace Google\Service\CloudIot;

class SendCommandToDeviceRequest extends \Google\Model
{
  
  public $binaryData;
  
  public $subfolder;

  
  public function setBinaryData($binaryData)
  {
    $this->binaryData = $binaryData;
  }
  
  public function getBinaryData()
  {
    return $this->binaryData;
  }
  
  public function setSubfolder($subfolder)
  {
    $this->subfolder = $subfolder;
  }
  
  public function getSubfolder()
  {
    return $this->subfolder;
  }
}


class_alias(SendCommandToDeviceRequest::class, 'Google_Service_CloudIot_SendCommandToDeviceRequest');
