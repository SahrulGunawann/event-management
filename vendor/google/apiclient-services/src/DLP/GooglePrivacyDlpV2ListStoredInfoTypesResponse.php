<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ListStoredInfoTypesResponse extends \Google\Collection
{
  protected $collection_key = 'storedInfoTypes';
  
  public $nextPageToken;
  protected $storedInfoTypesType = GooglePrivacyDlpV2StoredInfoType::class;
  protected $storedInfoTypesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStoredInfoTypes($storedInfoTypes)
  {
    $this->storedInfoTypes = $storedInfoTypes;
  }
  
  public function getStoredInfoTypes()
  {
    return $this->storedInfoTypes;
  }
}


class_alias(GooglePrivacyDlpV2ListStoredInfoTypesResponse::class, 'Google_Service_DLP_GooglePrivacyDlpV2ListStoredInfoTypesResponse');
