<?php


namespace Google\Service\Looker;

class ExportMetadataEncryptionKey extends \Google\Model
{
  
  public $cmek;
  
  public $version;

  
  public function setCmek($cmek)
  {
    $this->cmek = $cmek;
  }
  
  public function getCmek()
  {
    return $this->cmek;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ExportMetadataEncryptionKey::class, 'Google_Service_Looker_ExportMetadataEncryptionKey');
