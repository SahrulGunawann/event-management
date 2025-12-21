<?php


namespace Google\Service\Storage;

class HmacKey extends \Google\Model
{
  
  public $kind;
  protected $metadataType = HmacKeyMetadata::class;
  protected $metadataDataType = '';
  
  public $secret;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetadata(HmacKeyMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSecret($secret)
  {
    $this->secret = $secret;
  }
  
  public function getSecret()
  {
    return $this->secret;
  }
}


class_alias(HmacKey::class, 'Google_Service_Storage_HmacKey');
