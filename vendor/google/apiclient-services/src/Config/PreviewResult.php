<?php


namespace Google\Service\Config;

class PreviewResult extends \Google\Model
{
  
  public $binarySignedUri;
  
  public $jsonSignedUri;

  
  public function setBinarySignedUri($binarySignedUri)
  {
    $this->binarySignedUri = $binarySignedUri;
  }
  
  public function getBinarySignedUri()
  {
    return $this->binarySignedUri;
  }
  
  public function setJsonSignedUri($jsonSignedUri)
  {
    $this->jsonSignedUri = $jsonSignedUri;
  }
  
  public function getJsonSignedUri()
  {
    return $this->jsonSignedUri;
  }
}


class_alias(PreviewResult::class, 'Google_Service_Config_PreviewResult');
