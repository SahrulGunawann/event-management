<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1AudioStatusReport extends \Google\Model
{
  
  public $inputDevice;
  
  public $inputGain;
  
  public $inputMute;
  
  public $outputDevice;
  
  public $outputMute;
  
  public $outputVolume;
  
  public $reportTime;

  
  public function setInputDevice($inputDevice)
  {
    $this->inputDevice = $inputDevice;
  }
  
  public function getInputDevice()
  {
    return $this->inputDevice;
  }
  
  public function setInputGain($inputGain)
  {
    $this->inputGain = $inputGain;
  }
  
  public function getInputGain()
  {
    return $this->inputGain;
  }
  
  public function setInputMute($inputMute)
  {
    $this->inputMute = $inputMute;
  }
  
  public function getInputMute()
  {
    return $this->inputMute;
  }
  
  public function setOutputDevice($outputDevice)
  {
    $this->outputDevice = $outputDevice;
  }
  
  public function getOutputDevice()
  {
    return $this->outputDevice;
  }
  
  public function setOutputMute($outputMute)
  {
    $this->outputMute = $outputMute;
  }
  
  public function getOutputMute()
  {
    return $this->outputMute;
  }
  
  public function setOutputVolume($outputVolume)
  {
    $this->outputVolume = $outputVolume;
  }
  
  public function getOutputVolume()
  {
    return $this->outputVolume;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
}


class_alias(GoogleChromeManagementV1AudioStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1AudioStatusReport');
