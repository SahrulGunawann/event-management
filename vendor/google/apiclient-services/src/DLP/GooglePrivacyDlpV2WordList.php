<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2WordList extends \Google\Collection
{
  protected $collection_key = 'words';
  
  public $words;

  
  public function setWords($words)
  {
    $this->words = $words;
  }
  
  public function getWords()
  {
    return $this->words;
  }
}


class_alias(GooglePrivacyDlpV2WordList::class, 'Google_Service_DLP_GooglePrivacyDlpV2WordList');
