<?php


namespace Google\Service\StreetViewPublish;

class Imu extends \Google\Collection
{
  protected $collection_key = 'magUt';
  protected $accelMpspsType = Measurement3d::class;
  protected $accelMpspsDataType = 'array';
  protected $gyroRpsType = Measurement3d::class;
  protected $gyroRpsDataType = 'array';
  protected $magUtType = Measurement3d::class;
  protected $magUtDataType = 'array';

  
  public function setAccelMpsps($accelMpsps)
  {
    $this->accelMpsps = $accelMpsps;
  }
  
  public function getAccelMpsps()
  {
    return $this->accelMpsps;
  }
  
  public function setGyroRps($gyroRps)
  {
    $this->gyroRps = $gyroRps;
  }
  
  public function getGyroRps()
  {
    return $this->gyroRps;
  }
  
  public function setMagUt($magUt)
  {
    $this->magUt = $magUt;
  }
  
  public function getMagUt()
  {
    return $this->magUt;
  }
}


class_alias(Imu::class, 'Google_Service_StreetViewPublish_Imu');
