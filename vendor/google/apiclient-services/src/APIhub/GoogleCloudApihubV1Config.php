<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Config extends \Google\Model
{
  
  public const ENCRYPTION_TYPE_ENCRYPTION_TYPE_UNSPECIFIED = 'ENCRYPTION_TYPE_UNSPECIFIED';
  
  public const ENCRYPTION_TYPE_GMEK = 'GMEK';
  
  public const ENCRYPTION_TYPE_CMEK = 'CMEK';
  
  public $cmekKeyName;
  
  public $disableSearch;
  
  public $encryptionType;
  
  public $vertexLocation;

  
  public function setCmekKeyName($cmekKeyName)
  {
    $this->cmekKeyName = $cmekKeyName;
  }
  
  public function getCmekKeyName()
  {
    return $this->cmekKeyName;
  }
  
  public function setDisableSearch($disableSearch)
  {
    $this->disableSearch = $disableSearch;
  }
  
  public function getDisableSearch()
  {
    return $this->disableSearch;
  }
  
  public function setEncryptionType($encryptionType)
  {
    $this->encryptionType = $encryptionType;
  }
  
  public function getEncryptionType()
  {
    return $this->encryptionType;
  }
  
  public function setVertexLocation($vertexLocation)
  {
    $this->vertexLocation = $vertexLocation;
  }
  
  public function getVertexLocation()
  {
    return $this->vertexLocation;
  }
}


class_alias(GoogleCloudApihubV1Config::class, 'Google_Service_APIhub_GoogleCloudApihubV1Config');
