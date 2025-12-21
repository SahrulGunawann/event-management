<?php


namespace Google\Service\AndroidManagement;

class ExtensionConfig extends \Google\Collection
{
  protected $collection_key = 'signingKeyFingerprintsSha256';
  
  public $notificationReceiver;
  
  public $signingKeyFingerprintsSha256;

  
  public function setNotificationReceiver($notificationReceiver)
  {
    $this->notificationReceiver = $notificationReceiver;
  }
  
  public function getNotificationReceiver()
  {
    return $this->notificationReceiver;
  }
  
  public function setSigningKeyFingerprintsSha256($signingKeyFingerprintsSha256)
  {
    $this->signingKeyFingerprintsSha256 = $signingKeyFingerprintsSha256;
  }
  
  public function getSigningKeyFingerprintsSha256()
  {
    return $this->signingKeyFingerprintsSha256;
  }
}


class_alias(ExtensionConfig::class, 'Google_Service_AndroidManagement_ExtensionConfig');
