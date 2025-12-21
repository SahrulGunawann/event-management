<?php


namespace Google\Service\Directory;

class BluetoothAdapterInfo extends \Google\Model
{
  
  public $address;
  
  public $numConnectedDevices;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setNumConnectedDevices($numConnectedDevices)
  {
    $this->numConnectedDevices = $numConnectedDevices;
  }
  
  public function getNumConnectedDevices()
  {
    return $this->numConnectedDevices;
  }
}


class_alias(BluetoothAdapterInfo::class, 'Google_Service_Directory_BluetoothAdapterInfo');
