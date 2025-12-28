<?php


namespace Google\Service\CloudKMS;

class AsymmetricSignRequest extends \Google\Model
{
  
  public $data;
  
  public $dataCrc32c;
  protected $digestType = Digest::class;
  protected $digestDataType = '';
  
  public $digestCrc32c;

  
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
  
  public function setDigest(Digest $digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  
  public function setDigestCrc32c($digestCrc32c)
  {
    $this->digestCrc32c = $digestCrc32c;
  }
  
  public function getDigestCrc32c()
  {
    return $this->digestCrc32c;
  }
}


class_alias(AsymmetricSignRequest::class, 'Google_Service_CloudKMS_AsymmetricSignRequest');
