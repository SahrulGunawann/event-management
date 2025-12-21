<?php


namespace Google\Service\Gmail;

class CsePrivateKeyMetadata extends \Google\Model
{
  protected $hardwareKeyMetadataType = HardwareKeyMetadata::class;
  protected $hardwareKeyMetadataDataType = '';
  protected $kaclsKeyMetadataType = KaclsKeyMetadata::class;
  protected $kaclsKeyMetadataDataType = '';
  
  public $privateKeyMetadataId;

  
  public function setHardwareKeyMetadata(HardwareKeyMetadata $hardwareKeyMetadata)
  {
    $this->hardwareKeyMetadata = $hardwareKeyMetadata;
  }
  
  public function getHardwareKeyMetadata()
  {
    return $this->hardwareKeyMetadata;
  }
  
  public function setKaclsKeyMetadata(KaclsKeyMetadata $kaclsKeyMetadata)
  {
    $this->kaclsKeyMetadata = $kaclsKeyMetadata;
  }
  
  public function getKaclsKeyMetadata()
  {
    return $this->kaclsKeyMetadata;
  }
  
  public function setPrivateKeyMetadataId($privateKeyMetadataId)
  {
    $this->privateKeyMetadataId = $privateKeyMetadataId;
  }
  
  public function getPrivateKeyMetadataId()
  {
    return $this->privateKeyMetadataId;
  }
}


class_alias(CsePrivateKeyMetadata::class, 'Google_Service_Gmail_CsePrivateKeyMetadata');
