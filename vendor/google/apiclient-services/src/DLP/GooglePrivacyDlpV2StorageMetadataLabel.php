<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2StorageMetadataLabel extends \Google\Model
{
  
  public $key;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(GooglePrivacyDlpV2StorageMetadataLabel::class, 'Google_Service_DLP_GooglePrivacyDlpV2StorageMetadataLabel');
