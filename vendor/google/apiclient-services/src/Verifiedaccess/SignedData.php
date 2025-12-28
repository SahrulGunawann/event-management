<?php


namespace Google\Service\Verifiedaccess;

class SignedData extends \Google\Model
{
  
  public $data;
  
  public $signature;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setSignature($signature)
  {
    $this->signature = $signature;
  }
  
  public function getSignature()
  {
    return $this->signature;
  }
}


class_alias(SignedData::class, 'Google_Service_Verifiedaccess_SignedData');
