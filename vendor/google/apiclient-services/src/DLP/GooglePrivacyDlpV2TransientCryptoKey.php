<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransientCryptoKey extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GooglePrivacyDlpV2TransientCryptoKey::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransientCryptoKey');
