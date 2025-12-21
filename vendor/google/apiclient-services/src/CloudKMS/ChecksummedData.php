<?php


namespace Google\Service\CloudKMS;

class ChecksummedData extends \Google\Model
{
  
  public $crc32cChecksum;
  
  public $data;

  
  public function setCrc32cChecksum($crc32cChecksum)
  {
    $this->crc32cChecksum = $crc32cChecksum;
  }
  
  public function getCrc32cChecksum()
  {
    return $this->crc32cChecksum;
  }
  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
}


class_alias(ChecksummedData::class, 'Google_Service_CloudKMS_ChecksummedData');
