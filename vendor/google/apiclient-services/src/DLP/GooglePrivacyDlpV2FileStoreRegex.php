<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileStoreRegex extends \Google\Model
{
  protected $cloudStorageRegexType = GooglePrivacyDlpV2CloudStorageRegex::class;
  protected $cloudStorageRegexDataType = '';

  
  public function setCloudStorageRegex(GooglePrivacyDlpV2CloudStorageRegex $cloudStorageRegex)
  {
    $this->cloudStorageRegex = $cloudStorageRegex;
  }
  
  public function getCloudStorageRegex()
  {
    return $this->cloudStorageRegex;
  }
}


class_alias(GooglePrivacyDlpV2FileStoreRegex::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileStoreRegex');
