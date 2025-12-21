<?php


namespace Google\Service\Sheets;

class ChartAxisViewWindowOptions extends \Google\Model
{
  
  public const VIEW_WINDOW_MODE_DEFAULT_VIEW_WINDOW_MODE = 'DEFAULT_VIEW_WINDOW_MODE';
  
  public const VIEW_WINDOW_MODE_VIEW_WINDOW_MODE_UNSUPPORTED = 'VIEW_WINDOW_MODE_UNSUPPORTED';
  
  public const VIEW_WINDOW_MODE_EXPLICIT = 'EXPLICIT';
  
  public const VIEW_WINDOW_MODE_PRETTY = 'PRETTY';
  
  public $viewWindowMax;
  
  public $viewWindowMin;
  
  public $viewWindowMode;

  public function setViewWindowMax($viewWindowMax)
  {
    $this->viewWindowMax = $viewWindowMax;
  }
  public function getViewWindowMax()
  {
    return $this->viewWindowMax;
  }
  public function setViewWindowMin($viewWindowMin)
  {
    $this->viewWindowMin = $viewWindowMin;
  }
  public function getViewWindowMin()
  {
    return $this->viewWindowMin;
  }
  
  public function setViewWindowMode($viewWindowMode)
  {
    $this->viewWindowMode = $viewWindowMode;
  }
  
  public function getViewWindowMode()
  {
    return $this->viewWindowMode;
  }
}


class_alias(ChartAxisViewWindowOptions::class, 'Google_Service_Sheets_ChartAxisViewWindowOptions');
