<?php


namespace Google\Service\Config;

class PropertyChange extends \Google\Collection
{
  protected $collection_key = 'beforeSensitivePaths';
  
  public $after;
  
  public $afterSensitivePaths;
  
  public $before;
  
  public $beforeSensitivePaths;
  
  public $path;

  
  public function setAfter($after)
  {
    $this->after = $after;
  }
  
  public function getAfter()
  {
    return $this->after;
  }
  
  public function setAfterSensitivePaths($afterSensitivePaths)
  {
    $this->afterSensitivePaths = $afterSensitivePaths;
  }
  
  public function getAfterSensitivePaths()
  {
    return $this->afterSensitivePaths;
  }
  
  public function setBefore($before)
  {
    $this->before = $before;
  }
  
  public function getBefore()
  {
    return $this->before;
  }
  
  public function setBeforeSensitivePaths($beforeSensitivePaths)
  {
    $this->beforeSensitivePaths = $beforeSensitivePaths;
  }
  
  public function getBeforeSensitivePaths()
  {
    return $this->beforeSensitivePaths;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(PropertyChange::class, 'Google_Service_Config_PropertyChange');
