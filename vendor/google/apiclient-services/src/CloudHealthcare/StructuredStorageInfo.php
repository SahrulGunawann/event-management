<?php


namespace Google\Service\CloudHealthcare;

class StructuredStorageInfo extends \Google\Model
{
  
  public $sizeBytes;

  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
}


class_alias(StructuredStorageInfo::class, 'Google_Service_CloudHealthcare_StructuredStorageInfo');
