<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Dictionary extends \Google\Model
{
  protected $cloudStoragePathType = GooglePrivacyDlpV2CloudStoragePath::class;
  protected $cloudStoragePathDataType = '';
  protected $wordListType = GooglePrivacyDlpV2WordList::class;
  protected $wordListDataType = '';

  
  public function setCloudStoragePath(GooglePrivacyDlpV2CloudStoragePath $cloudStoragePath)
  {
    $this->cloudStoragePath = $cloudStoragePath;
  }
  
  public function getCloudStoragePath()
  {
    return $this->cloudStoragePath;
  }
  
  public function setWordList(GooglePrivacyDlpV2WordList $wordList)
  {
    $this->wordList = $wordList;
  }
  
  public function getWordList()
  {
    return $this->wordList;
  }
}


class_alias(GooglePrivacyDlpV2Dictionary::class, 'Google_Service_DLP_GooglePrivacyDlpV2Dictionary');
