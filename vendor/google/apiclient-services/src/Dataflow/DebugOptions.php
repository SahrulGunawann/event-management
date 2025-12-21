<?php


namespace Google\Service\Dataflow;

class DebugOptions extends \Google\Model
{
  protected $dataSamplingType = DataSamplingConfig::class;
  protected $dataSamplingDataType = '';
  
  public $enableHotKeyLogging;

  
  public function setDataSampling(DataSamplingConfig $dataSampling)
  {
    $this->dataSampling = $dataSampling;
  }
  
  public function getDataSampling()
  {
    return $this->dataSampling;
  }
  
  public function setEnableHotKeyLogging($enableHotKeyLogging)
  {
    $this->enableHotKeyLogging = $enableHotKeyLogging;
  }
  
  public function getEnableHotKeyLogging()
  {
    return $this->enableHotKeyLogging;
  }
}


class_alias(DebugOptions::class, 'Google_Service_Dataflow_DebugOptions');
