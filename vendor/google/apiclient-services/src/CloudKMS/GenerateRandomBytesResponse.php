<?php


namespace Google\Service\CloudKMS;

class GenerateRandomBytesResponse extends \Google\Model
{
  
  public $data;
  
  public $dataCrc32c;

  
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
}


class_alias(GenerateRandomBytesResponse::class, 'Google_Service_CloudKMS_GenerateRandomBytesResponse');
