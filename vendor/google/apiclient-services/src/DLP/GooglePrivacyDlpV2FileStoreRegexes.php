<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FileStoreRegexes extends \Google\Collection
{
  protected $collection_key = 'patterns';
  protected $patternsType = GooglePrivacyDlpV2FileStoreRegex::class;
  protected $patternsDataType = 'array';

  
  public function setPatterns($patterns)
  {
    $this->patterns = $patterns;
  }
  
  public function getPatterns()
  {
    return $this->patterns;
  }
}


class_alias(GooglePrivacyDlpV2FileStoreRegexes::class, 'Google_Service_DLP_GooglePrivacyDlpV2FileStoreRegexes');
