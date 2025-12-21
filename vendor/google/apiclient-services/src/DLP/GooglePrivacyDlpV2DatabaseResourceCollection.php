<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DatabaseResourceCollection extends \Google\Model
{
  protected $includeRegexesType = GooglePrivacyDlpV2DatabaseResourceRegexes::class;
  protected $includeRegexesDataType = '';

  
  public function setIncludeRegexes(GooglePrivacyDlpV2DatabaseResourceRegexes $includeRegexes)
  {
    $this->includeRegexes = $includeRegexes;
  }
  
  public function getIncludeRegexes()
  {
    return $this->includeRegexes;
  }
}


class_alias(GooglePrivacyDlpV2DatabaseResourceCollection::class, 'Google_Service_DLP_GooglePrivacyDlpV2DatabaseResourceCollection');
