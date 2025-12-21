<?php


namespace Google\Service\Testing;

class RoboStartingIntent extends \Google\Model
{
  protected $launcherActivityType = LauncherActivityIntent::class;
  protected $launcherActivityDataType = '';
  protected $noActivityType = NoActivityIntent::class;
  protected $noActivityDataType = '';
  protected $startActivityType = StartActivityIntent::class;
  protected $startActivityDataType = '';
  
  public $timeout;

  
  public function setLauncherActivity(LauncherActivityIntent $launcherActivity)
  {
    $this->launcherActivity = $launcherActivity;
  }
  
  public function getLauncherActivity()
  {
    return $this->launcherActivity;
  }
  
  public function setNoActivity(NoActivityIntent $noActivity)
  {
    $this->noActivity = $noActivity;
  }
  
  public function getNoActivity()
  {
    return $this->noActivity;
  }
  
  public function setStartActivity(StartActivityIntent $startActivity)
  {
    $this->startActivity = $startActivity;
  }
  
  public function getStartActivity()
  {
    return $this->startActivity;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(RoboStartingIntent::class, 'Google_Service_Testing_RoboStartingIntent');
