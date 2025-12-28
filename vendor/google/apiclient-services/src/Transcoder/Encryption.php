<?php


namespace Google\Service\Transcoder;

class Encryption extends \Google\Model
{
  protected $aes128Type = Aes128Encryption::class;
  protected $aes128DataType = '';
  protected $drmSystemsType = DrmSystems::class;
  protected $drmSystemsDataType = '';
  
  public $id;
  protected $mpegCencType = MpegCommonEncryption::class;
  protected $mpegCencDataType = '';
  protected $sampleAesType = SampleAesEncryption::class;
  protected $sampleAesDataType = '';
  protected $secretManagerKeySourceType = SecretManagerSource::class;
  protected $secretManagerKeySourceDataType = '';

  
  public function setAes128(Aes128Encryption $aes128)
  {
    $this->aes128 = $aes128;
  }
  
  public function getAes128()
  {
    return $this->aes128;
  }
  
  public function setDrmSystems(DrmSystems $drmSystems)
  {
    $this->drmSystems = $drmSystems;
  }
  
  public function getDrmSystems()
  {
    return $this->drmSystems;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMpegCenc(MpegCommonEncryption $mpegCenc)
  {
    $this->mpegCenc = $mpegCenc;
  }
  
  public function getMpegCenc()
  {
    return $this->mpegCenc;
  }
  
  public function setSampleAes(SampleAesEncryption $sampleAes)
  {
    $this->sampleAes = $sampleAes;
  }
  
  public function getSampleAes()
  {
    return $this->sampleAes;
  }
  
  public function setSecretManagerKeySource(SecretManagerSource $secretManagerKeySource)
  {
    $this->secretManagerKeySource = $secretManagerKeySource;
  }
  
  public function getSecretManagerKeySource()
  {
    return $this->secretManagerKeySource;
  }
}


class_alias(Encryption::class, 'Google_Service_Transcoder_Encryption');
