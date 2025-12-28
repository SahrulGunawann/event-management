<?php


namespace Google\Service\MigrationCenterAPI;

class DiskUsageSample extends \Google\Model
{
  
  public $averageIops;
  
  public $averageReadIops;
  
  public $averageWriteIops;

  
  public function setAverageIops($averageIops)
  {
    $this->averageIops = $averageIops;
  }
  
  public function getAverageIops()
  {
    return $this->averageIops;
  }
  
  public function setAverageReadIops($averageReadIops)
  {
    $this->averageReadIops = $averageReadIops;
  }
  
  public function getAverageReadIops()
  {
    return $this->averageReadIops;
  }
  
  public function setAverageWriteIops($averageWriteIops)
  {
    $this->averageWriteIops = $averageWriteIops;
  }
  
  public function getAverageWriteIops()
  {
    return $this->averageWriteIops;
  }
}


class_alias(DiskUsageSample::class, 'Google_Service_MigrationCenterAPI_DiskUsageSample');
