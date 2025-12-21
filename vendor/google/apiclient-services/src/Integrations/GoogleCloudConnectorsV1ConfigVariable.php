<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1ConfigVariable extends \Google\Model
{
  
  public $boolValue;
  protected $encryptionKeyValueType = GoogleCloudConnectorsV1EncryptionKey::class;
  protected $encryptionKeyValueDataType = '';
  
  public $intValue;
  
  public $key;
  protected $secretValueType = GoogleCloudConnectorsV1Secret::class;
  protected $secretValueDataType = '';
  
  public $stringValue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setEncryptionKeyValue(GoogleCloudConnectorsV1EncryptionKey $encryptionKeyValue)
  {
    $this->encryptionKeyValue = $encryptionKeyValue;
  }
  
  public function getEncryptionKeyValue()
  {
    return $this->encryptionKeyValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setSecretValue(GoogleCloudConnectorsV1Secret $secretValue)
  {
    $this->secretValue = $secretValue;
  }
  
  public function getSecretValue()
  {
    return $this->secretValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(GoogleCloudConnectorsV1ConfigVariable::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1ConfigVariable');
