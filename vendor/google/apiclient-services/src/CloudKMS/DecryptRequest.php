<?php


namespace Google\Service\CloudKMS;

class DecryptRequest extends \Google\Model
{
  
  public $additionalAuthenticatedData;
  
  public $additionalAuthenticatedDataCrc32c;
  
  public $ciphertext;
  
  public $ciphertextCrc32c;

  
  public function setAdditionalAuthenticatedData($additionalAuthenticatedData)
  {
    $this->additionalAuthenticatedData = $additionalAuthenticatedData;
  }
  
  public function getAdditionalAuthenticatedData()
  {
    return $this->additionalAuthenticatedData;
  }
  
  public function setAdditionalAuthenticatedDataCrc32c($additionalAuthenticatedDataCrc32c)
  {
    $this->additionalAuthenticatedDataCrc32c = $additionalAuthenticatedDataCrc32c;
  }
  
  public function getAdditionalAuthenticatedDataCrc32c()
  {
    return $this->additionalAuthenticatedDataCrc32c;
  }
  
  public function setCiphertext($ciphertext)
  {
    $this->ciphertext = $ciphertext;
  }
  
  public function getCiphertext()
  {
    return $this->ciphertext;
  }
  
  public function setCiphertextCrc32c($ciphertextCrc32c)
  {
    $this->ciphertextCrc32c = $ciphertextCrc32c;
  }
  
  public function getCiphertextCrc32c()
  {
    return $this->ciphertextCrc32c;
  }
}


class_alias(DecryptRequest::class, 'Google_Service_CloudKMS_DecryptRequest');
