<?php


namespace Google\Service\ToolResults;

class AppStartTime extends \Google\Model
{
  protected $fullyDrawnTimeType = Duration::class;
  protected $fullyDrawnTimeDataType = '';
  protected $initialDisplayTimeType = Duration::class;
  protected $initialDisplayTimeDataType = '';

  
  public function setFullyDrawnTime(Duration $fullyDrawnTime)
  {
    $this->fullyDrawnTime = $fullyDrawnTime;
  }
  
  public function getFullyDrawnTime()
  {
    return $this->fullyDrawnTime;
  }
  
  public function setInitialDisplayTime(Duration $initialDisplayTime)
  {
    $this->initialDisplayTime = $initialDisplayTime;
  }
  
  public function getInitialDisplayTime()
  {
    return $this->initialDisplayTime;
  }
}


class_alias(AppStartTime::class, 'Google_Service_ToolResults_AppStartTime');
