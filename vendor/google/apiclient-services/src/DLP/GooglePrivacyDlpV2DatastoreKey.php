<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DatastoreKey extends \Google\Model
{
  protected $entityKeyType = GooglePrivacyDlpV2Key::class;
  protected $entityKeyDataType = '';

  
  public function setEntityKey(GooglePrivacyDlpV2Key $entityKey)
  {
    $this->entityKey = $entityKey;
  }
  
  public function getEntityKey()
  {
    return $this->entityKey;
  }
}


class_alias(GooglePrivacyDlpV2DatastoreKey::class, 'Google_Service_DLP_GooglePrivacyDlpV2DatastoreKey');
