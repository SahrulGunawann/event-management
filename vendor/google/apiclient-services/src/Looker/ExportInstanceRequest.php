<?php


namespace Google\Service\Looker;

class ExportInstanceRequest extends \Google\Model
{
  protected $encryptionConfigType = ExportEncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $gcsUri;

  
  public function setEncryptionConfig(ExportEncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
}


class_alias(ExportInstanceRequest::class, 'Google_Service_Looker_ExportInstanceRequest');
