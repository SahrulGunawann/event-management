<?php


namespace Google\Service\CloudKMS;

class MacVerifyRequest extends \Google\Model
{
  
  public $data;
  
  public $dataCrc32c;
  
  public $mac;
  
  public $macCrc32c;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setDataCrc32c($dataCrc32c)
  {
    $this->dataCrc32c = $dataCrc32c;
  }
  
  public function getDataCrc32c()
  {
    return $this->dataCrc32c;
  }
  
  public function setMac($mac)
  {
    $this->mac = $mac;
  }
  
  public function getMac()
  {
    return $this->mac;
  }
  
  public function setMacCrc32c($macCrc32c)
  {
    $this->macCrc32c = $macCrc32c;
  }
  
  public function getMacCrc32c()
  {
    return $this->macCrc32c;
  }
}


class_alias(MacVerifyRequest::class, 'Google_Service_CloudKMS_MacVerifyRequest');
