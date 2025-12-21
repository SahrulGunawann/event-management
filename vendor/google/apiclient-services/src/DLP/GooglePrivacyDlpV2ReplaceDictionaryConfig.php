<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ReplaceDictionaryConfig extends \Google\Model
{
  protected $wordListType = GooglePrivacyDlpV2WordList::class;
  protected $wordListDataType = '';

  
  public function setWordList(GooglePrivacyDlpV2WordList $wordList)
  {
    $this->wordList = $wordList;
  }
  
  public function getWordList()
  {
    return $this->wordList;
  }
}


class_alias(GooglePrivacyDlpV2ReplaceDictionaryConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2ReplaceDictionaryConfig');
