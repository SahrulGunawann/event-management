<?php


namespace Google\Service\CloudKMS;

class RawDecryptRequest extends \Google\Model
{
  
  public $additionalAuthenticatedData;
  
  public $additionalAuthenticatedDataCrc32c;
  
  public $ciphertext;
  
  public $ciphertextCrc32c;
  
  public $initializationVector;
  
  public $initializationVectorCrc32c;
  
  public $tagLength;

  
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
  
  public function setInitializationVector($initializationVector)
  {
    $this->initializationVector = $initializationVector;
  }
  
  public function getInitializationVector()
  {
    return $this->initializationVector;
  }
  
  public function setInitializationVectorCrc32c($initializationVectorCrc32c)
  {
    $this->initializationVectorCrc32c = $initializationVectorCrc32c;
  }
  
  public function getInitializationVectorCrc32c()
  {
    return $this->initializationVectorCrc32c;
  }
  
  public function setTagLength($tagLength)
  {
    $this->tagLength = $tagLength;
  }
  
  public function getTagLength()
  {
    return $this->tagLength;
  }
}


class_alias(RawDecryptRequest::class, 'Google_Service_CloudKMS_RawDecryptRequest');
