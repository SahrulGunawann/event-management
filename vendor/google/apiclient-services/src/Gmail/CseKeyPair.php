<?php


namespace Google\Service\Gmail;

class CseKeyPair extends \Google\Collection
{
  
  public const ENABLEMENT_STATE_stateUnspecified = 'stateUnspecified';
  
  public const ENABLEMENT_STATE_enabled = 'enabled';
  
  public const ENABLEMENT_STATE_disabled = 'disabled';
  protected $collection_key = 'subjectEmailAddresses';
  
  public $disableTime;
  
  public $enablementState;
  
  public $keyPairId;
  
  public $pem;
  
  public $pkcs7;
  protected $privateKeyMetadataType = CsePrivateKeyMetadata::class;
  protected $privateKeyMetadataDataType = 'array';
  
  public $subjectEmailAddresses;

  
  public function setDisableTime($disableTime)
  {
    $this->disableTime = $disableTime;
  }
  
  public function getDisableTime()
  {
    return $this->disableTime;
  }
  
  public function setEnablementState($enablementState)
  {
    $this->enablementState = $enablementState;
  }
  
  public function getEnablementState()
  {
    return $this->enablementState;
  }
  
  public function setKeyPairId($keyPairId)
  {
    $this->keyPairId = $keyPairId;
  }
  
  public function getKeyPairId()
  {
    return $this->keyPairId;
  }
  
  public function setPem($pem)
  {
    $this->pem = $pem;
  }
  
  public function getPem()
  {
    return $this->pem;
  }
  
  public function setPkcs7($pkcs7)
  {
    $this->pkcs7 = $pkcs7;
  }
  
  public function getPkcs7()
  {
    return $this->pkcs7;
  }
  
  public function setPrivateKeyMetadata($privateKeyMetadata)
  {
    $this->privateKeyMetadata = $privateKeyMetadata;
  }
  
  public function getPrivateKeyMetadata()
  {
    return $this->privateKeyMetadata;
  }
  
  public function setSubjectEmailAddresses($subjectEmailAddresses)
  {
    $this->subjectEmailAddresses = $subjectEmailAddresses;
  }
  
  public function getSubjectEmailAddresses()
  {
    return $this->subjectEmailAddresses;
  }
}


class_alias(CseKeyPair::class, 'Google_Service_Gmail_CseKeyPair');
